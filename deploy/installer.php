<?php

declare(strict_types=1);

namespace WhatsJet\Deploy;

use PDO;
use RuntimeException;
use Throwable;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

// The dashboard supplies the session-pooler URI. The actual password is a separate
// field so punctuation in it never needs to be percent-encoded or parsed as a URL.
function sessionSettings(string $uri): array
{
    $url = parse_url(trim($uri));
    if (!$url || !in_array($url['scheme'] ?? '', ['postgres', 'postgresql'], true)
        || !preg_match('/^[a-z0-9-]+\.pooler\.supabase\.com$/D', $url['host'] ?? '')
        || !preg_match('/^postgres\.([a-z0-9]{10,40})$/D', $url['user'] ?? '', $match)
        || ($url['port'] ?? 5432) !== 5432 || ($url['path'] ?? '') !== '/postgres') {
        throw new RuntimeException('Copy the Supabase Session pooler URI on port 5432, including postgres.<project-ref>.');
    }

    return ['host' => $url['host'], 'ref' => $match[1]];
}

function dbConnection(array $settings, string $role, string $password): PDO
{
    if (getenv('WHATSJET_VPS') === 'local') {
        if ($settings['host'] !== 'db' || $settings['ref'] !== '') {
            throw new RuntimeException('This volume belongs to a different database mode.');
        }
        return new PDO('pgsql:host=db;port=5432;dbname=postgres;sslmode=disable;connect_timeout=12',
            $role, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    if ($settings['ref'] === '') {
        throw new RuntimeException('An isolated local database is required for this volume.');
    }
    $dsn = 'pgsql:host='.$settings['host'].';port=5432;dbname=postgres;sslmode=require;connect_timeout=12';
    return new PDO($dsn, $role.'.'.$settings['ref'], $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

function checkLogin(string $email, string $password): void
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
        throw new RuntimeException('Set ADMIN_EMAIL to a valid email address.');
    }
    if (strlen($password) < 12 || strlen($password) > 72) {
        throw new RuntimeException('Set ADMIN_PASSWORD to a unique password of 12 to 72 bytes.');
    }
}

function installSchema(PDO $db, string $rolePassword, string $email, string $adminPassword, ?string $wrappedFormKey = null): void
{
    checkLogin($email, $adminPassword);
    $sql = trim(file_get_contents(__DIR__.'/../database/postgresql.sql'));
    if (!str_ends_with($sql, 'COMMIT;') || substr_count($sql, 'BEGIN;') !== 1
        || substr_count($sql, 'COMMIT;') !== 1 || substr_count($sql, 'CREATE TABLE "') !== 46) {
        throw new RuntimeException('The packaged database schema is incomplete.');
    }
    $sql = str_replace('BEGIN;', '', substr($sql, 0, -strlen('COMMIT;')));
    $db->beginTransaction();
    try {
        $db->exec("SET LOCAL lock_timeout = '8s'");
        $db->query('SELECT pg_advisory_xact_lock(725334490)');
        if ($db->query("SELECT 1 FROM pg_namespace WHERE nspname = 'whatsjet'
            UNION ALL SELECT 1 FROM pg_roles WHERE rolname = 'whatsjet_app'")->fetchColumn()) {
            throw new RuntimeException('An existing WhatsJet installation was found. Restore its disk or use a new Supabase project. No existing data was changed.');
        }
        $db->exec($sql);
        $create = $db->prepare("UPDATE whatsjet.users SET email=?, password=?, status=1, updated_at=now()
            WHERE _id=1 AND username='superadmin' AND user_roles__id=1 AND status=0
            AND email IS NULL AND password IS NULL");
        $create->execute([$email, password_hash($adminPassword, PASSWORD_BCRYPT, ['cost' => 12])]);
        if ($create->rowCount() !== 1) {
            throw new RuntimeException('Unable to activate the initial administrator.');
        }
        if ($wrappedFormKey !== null) {
            // The preview's state must commit with the schema, before role activation.
            $db->exec(file_get_contents(__DIR__.'/preview.sql'));
            $db->prepare('INSERT INTO whatsjet.render_keys (id, sealed_key) VALUES (1, ?)')
                ->execute([$wrappedFormKey]);
        }
        $db->exec('RESET ROLE');
        $db->exec('ALTER ROLE whatsjet_app LOGIN PASSWORD '.$db->quote($rolePassword));
        $db->commit();
    } catch (Throwable $error) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
}

function assertInstalled(PDO $db): void
{
    $count = $db->query("SELECT count(*) FROM pg_tables WHERE schemaname='whatsjet' AND rowsecurity")->fetchColumn();
    if ((int) $count < 46 || !$db->query('SELECT 1 FROM whatsjet.users WHERE user_roles__id=1 LIMIT 1')->fetchColumn()) {
        throw new RuntimeException('The existing database is incomplete. Restore the matching database backup.');
    }
}

function saveFile(string $path, string $content): void
{
    $temp = $path.'.'.bin2hex(random_bytes(8)).'.tmp';
    if (file_put_contents($temp, $content, LOCK_EX) !== strlen($content) || !rename($temp, $path)) {
        throw new RuntimeException('The application disk must be writable.');
    }
}

function provision(string $folder, string $appUrl, callable $connection, bool $install = false): void
{
    umask(0077);
    if (!preg_match('~^https://[a-z0-9.-]+$~iD', $appUrl)) {
        throw new RuntimeException('Set APP_URL to the HTTPS origin of the application.');
    }
    if (getenv('WHATSJET_VPS') && getenv('WHATSJET_FREE_PREVIEW')) {
        throw new RuntimeException('Cannot mix VPS and Render modes.');
    }
    if (getenv('WHATSJET_FREE_PREVIEW') === '1') {
        require_once __DIR__.'/free.php';
        provisionPreview($folder, $appUrl, $connection);
        return;
    }
    $path = $folder.'/installation.json';
    $pending = $path.'.pending';
    if (is_file($path)) {
        $settings = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    } else {
        if (getenv('WHATSJET_VPS') && !$install) {
            throw new RuntimeException('VPS installation missing. Restore the original volume or run the first-time installer.');
        }
        $target = getenv('WHATSJET_VPS') === 'local'
            ? ['host' => 'db', 'ref' => '']
            : sessionSettings((string) getenv('SUPABASE_SESSION_URI'));
        if (is_file($pending)) {
            $settings = json_decode(file_get_contents($pending), true, flags: JSON_THROW_ON_ERROR);
            if ($target['host'] !== $settings['host'] || $target['ref'] !== $settings['ref']) {
                throw new RuntimeException('The pending installation belongs to a different project. Use its original disk.');
            }
        } else {
            $settings = $target + ['password' => bin2hex(random_bytes(32)), 'key' => 'base64:'.base64_encode(random_bytes(32))];
        }
        $email = trim((string) getenv('ADMIN_EMAIL'));
        $adminPassword = (string) getenv('ADMIN_PASSWORD');
        checkLogin($email, $adminPassword);
        $password = (string) getenv('SUPABASE_DB_PASSWORD');
        if ($password === '' || $password === $adminPassword) {
            throw new RuntimeException('Use a database password different from the administrator password.');
        }
        $db = $connection($settings, 'postgres', $password);
        $exists = $db->query("SELECT 1 FROM pg_namespace WHERE nspname='whatsjet'")->fetchColumn();
        if (!$exists) {
            if (!is_file($folder.'/whatsjet-form.key')) {
                $rsa = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 3072]);
                if (!$rsa || !openssl_pkey_export($rsa, $pem)) {
                    throw new RuntimeException('Cannot create the application form key.');
                }
                saveFile($folder.'/whatsjet-form.key', $pem);
            }
            saveFile($pending, json_encode($settings, JSON_THROW_ON_ERROR));
            installSchema($db, $settings['password'], $email, $adminPassword);
        } elseif (!is_file($pending)) {
            throw new RuntimeException('WhatsJet already exists. Reconnect its original disk. Existing accounts were not modified.');
        }
        $db = null;
        // A pending marker allows an interrupted deployment to reconnect after commit.
    }

    if (!is_readable($folder.'/whatsjet-form.key') || !openssl_pkey_get_private(file_get_contents($folder.'/whatsjet-form.key'))) {
        throw new RuntimeException('Restore the original form key from the persistent disk.');
    }
    for ($attempt=0; ; $attempt++) {
        try {
            $app = $connection($settings, 'whatsjet_app', $settings['password']);
            break;
        } catch (\PDOException $error) {
            if ($attempt >= 4) {
                throw $error;
            }
            sleep(3);
        }
    }
    assertInstalled($app);
    installCrmBridge($app);
    if (!is_file($path) && !rename($pending, $path)) {
        throw new RuntimeException('Could not complete disk setup.');
    }

    writeRuntime($folder, $appUrl, $settings);
}

function writeRuntime(string $folder, string $appUrl, array $settings, bool $preview = false): void
{
    $local = getenv('WHATSJET_VPS') === 'local';
    $env = [
        'APP_NAME' => 'WhatsJet', 'APP_ENV' => 'production', 'APP_DEBUG' => 'false',
        'APP_URL' => $appUrl, 'APP_KEY' => $settings['key'], 'FORCE_HTTPS' => 'true',
        'SESSION_SECURE_COOKIE' => 'true', 'SESSION_DRIVER' => $preview ? 'preview' : 'file', 'CACHE_STORE' => 'file',
        'DB_CONNECTION' => 'pgsql', 'DB_HOST' => $settings['host'], 'DB_SCHEMA' => 'whatsjet',
        'DB_PORT' => '5432', 'DB_SSLMODE' => $local ? 'disable' : 'require', 'DB_DATABASE' => 'postgres',
        'DB_USERNAME' => $local ? 'whatsjet_app' : 'whatsjet_app.'.$settings['ref'], 'DB_PASSWORD' => $settings['password'],
        'QUEUE_CONNECTION' => 'database', 'MAIL_MAILER' => 'log', 'LOG_CHANNEL' => 'stderr', 'LOG_LEVEL' => 'warning',
    ];
    $content = '';
    foreach ($env as $name => $value) {
        $content .= $name.'='.$value."\n";
    }
    saveFile($folder.'/runtime.env', $content);
}

function installCrmBridge(PDO $app): void
{
    if ((int) $app->query("SELECT count(*) FROM pg_tables WHERE schemaname='whatsjet'
        AND tablename IN ('crm_bridges','crm_receipts') AND rowsecurity")->fetchColumn() === 2) {
        return;
    }
    $sql = file_get_contents(__DIR__.'/crm-bridge.sql');
    if (!$sql) {
        throw new RuntimeException('The CRM database upgrade is missing.');
    }
    $app->exec($sql);
}
