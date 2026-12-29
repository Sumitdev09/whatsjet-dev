<?php

declare(strict_types=1);

namespace WhatsJet\Deploy;

use PDOException;
use RuntimeException;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

// Free services start with an empty filesystem. Derive independent per-project keys
// from the Render-generated secret. Never derive anything from an admin password.
function provisionPreview(string $folder, string $appUrl, callable $connection): void
{
    $target = sessionSettings((string) getenv('SUPABASE_SESSION_URI'));
    $secret = base64_decode((string) getenv('WHATSJET_DEPLOY_KEY'), true);
    if ($secret === false || strlen($secret) !== 32) {
        throw new RuntimeException('Restore the original 256-bit WHATSJET_DEPLOY_KEY from Render.');
    }
    $derive = static fn (string $purpose): string =>
        hash_hkdf('sha256', $secret, 32, 'whatsjet/free/v1/'.$purpose, $target['ref']);
    $settings = $target + [
        'password' => bin2hex($derive('app-role')),
        'key' => 'base64:'.base64_encode($derive('laravel')),
    ];
    $openApp = static fn () => $connection($settings, 'whatsjet_app', $settings['password']);
    try {
        $app = $openApp();
    } catch (PDOException $error) {
        $password = (string) getenv('SUPABASE_DB_PASSWORD');
        if ($password === '' || $password === 'configured') {
            throw new RuntimeException('Check the Session pooler and the original WHATSJET_DEPLOY_KEY. For first setup, supply the database password.');
        }
        $admin = $connection($settings, 'postgres', $password);
        if ($admin->query("SELECT 1 FROM pg_namespace WHERE nspname='whatsjet'
            UNION ALL SELECT 1 FROM pg_roles WHERE rolname='whatsjet_app'")->fetchColumn()) {
            throw new RuntimeException('An installation already exists. Check the original Render key and database access. Nothing was changed.');
        }
        $email = trim((string) getenv('ADMIN_EMAIL'));
        $pass = (string) getenv('ADMIN_PASSWORD');
        checkLogin($email, $pass);
        if (hash_equals($password, $pass)) {
            throw new RuntimeException('Use different passwords for the database and administrator.');
        }
        $rsa = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 3072]);
        if (!$rsa || !openssl_pkey_export($rsa, $pem)) {
            throw new RuntimeException('Could not create the application form key.');
        }
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $sealed = base64_encode($nonce.sodium_crypto_secretbox($pem, $nonce, $derive('form-key')));
        installSchema($admin, $settings['password'], $email, $pass, $sealed);
        $admin = null;
        // The Supabase session pooler can briefly cache the missing login.
        for ($attempt = 0; ; $attempt++) {
            try {
                $app = $openApp();
                break;
            } catch (PDOException $error) {
                if ($attempt >= 4) {
                    throw $error;
                }
                sleep(3);
            }
        }
    }

    assertInstalled($app);
    installCrmBridge($app);
    $value = $app->query('SELECT sealed_key FROM whatsjet.render_keys WHERE id=1')->fetchColumn();
    $raw = base64_decode((string) $value, true);
    $length = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
    if (!$raw || strlen($raw) < $length + SODIUM_CRYPTO_SECRETBOX_MACBYTES) {
        throw new RuntimeException('Restore the original encrypted form key before restarting.');
    }
    $pem = sodium_crypto_secretbox_open(substr($raw, $length), substr($raw, 0, $length), $derive('form-key'));
    if (!$pem || !openssl_pkey_get_private($pem)) {
        throw new RuntimeException('Cannot open the form key. Check the original deployment key.');
    }
    saveFile($folder.'/whatsjet-form.key', $pem);
    writeRuntime($folder, $appUrl, $settings, true);
}
