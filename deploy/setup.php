<?php

declare(strict_types=1);

require __DIR__.'/installer.php';

try {
    $url = rtrim(getenv('APP_URL') ?: (string) getenv('RENDER_EXTERNAL_URL'), '/');
    WhatsJet\Deploy\provision('/var/lib/whatsjet/private', $url, 'WhatsJet\\Deploy\\dbConnection');
    echo "WhatsJet database and persistent keys verified.\n";
} catch (Throwable $failure) {
    // Driver errors can include a DSN or a statement. Never print them.
    $reason = get_class($failure) === RuntimeException::class ? $failure->getMessage()
        : 'Check the Supabase session pooler URI, database password, role permissions and writable disk.';
    fwrite(STDERR, "WhatsJet startup failed. ".$reason."\n");
    exit(1);
}
