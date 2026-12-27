<?php

declare(strict_types=1);

// One-off CLI container. Never pass initial passwords in command arguments, the
// image, Compose service environment, or logs. Normal starts cannot install.
if (PHP_SAPI !== 'cli') {
    exit(1);
}
require __DIR__.'/installer.php';

use function WhatsJet\Deploy\{provision, sessionSettings};

try {
    $mode = getenv('WHATSJET_VPS');
    if (!in_array($mode, ['local', 'supabase'], true) || getenv('WHATSJET_FREE_PREVIEW')) {
        throw new RuntimeException('Use the VPS installer with an isolated database.');
    }
    $folder = '/var/lib/whatsjet/private';
    if (!is_dir($folder) && !mkdir($folder, 0700, true)) {
        throw new RuntimeException('Cannot create the private installation directory.');
    }
    $lock = fopen($folder.'/vps-install.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        throw new RuntimeException('Another installation is in progress.');
    }
    if (is_file($folder.'/installation.json')) {
        throw new RuntimeException('This installation already exists. Run python3 vps.py start instead.');
    }
    $input = json_decode(stream_get_contents(STDIN, 16384), true, 8, JSON_THROW_ON_ERROR);
    foreach (['ADMIN_EMAIL', 'ADMIN_PASSWORD', 'SUPABASE_DB_PASSWORD', 'SUPABASE_SESSION_URI'] as $key) {
        $value = $input[$key] ?? '';
        if (!is_string($value) || str_contains($value, "\0")) {
            throw new RuntimeException('Invalid setup input.');
        }
        putenv($key.'='.$value);
    }
    if ($mode === 'supabase') {
        sessionSettings(getenv('SUPABASE_SESSION_URI'));
    }
    provision($folder, (string) getenv('APP_URL'), 'WhatsJet\\Deploy\\dbConnection', true);
    echo "New database and administrator verified.\n";
} catch (Throwable $e) {
    $message = get_class($e) === RuntimeException::class ? $e->getMessage()
        : 'Check database connectivity, Session pooler credentials, privileges and volume permissions.';
    fwrite(STDERR, "VPS setup stopped. ".$message."\n");
    exit(1);
}
