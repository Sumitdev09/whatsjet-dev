<?php
declare(strict_types=1);
// One release smoke test, restricted to this test host and the first ten minutes
// after image creation. No credentials, cookies, redirects or recurring pings.
$url = 'https://whatsjet-workspace-review.onrender.com';
$stamp = '/var/lib/whatsjet/browser-checked';
if (PHP_SAPI !== 'cli' || getenv('APP_URL') !== $url || !is_file($stamp)
    || time() - filemtime($stamp) > 600) {
    exit(0);
}
foreach ([28, 20, 20] as $delay) {
    sleep($delay);
    $seen = false;
    $handle = curl_init($url.'/auth/login');
    curl_setopt_array($handle, [
        CURLOPT_FOLLOWLOCATION => false, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12, CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_USERAGENT => 'WhatsJet-Release-Check/1.0',
        CURLOPT_HEADERFUNCTION => static function ($ch, $line) use (&$seen) {
            if (strtolower(trim($line)) === 'x-whatsjet-preview: startup-v2') $seen = true;
            return strlen($line);
        },
    ]);
    $page = curl_exec($handle);
    $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    $ok = $seen && $status === 200 && is_string($page)
        && str_contains($page, 'lwLoginEmail') && str_contains($page, 'lwLoginPassword');
    printf("Public HTTPS GET /auth/login status=%d release=%s form=%s curl_code=%d\n",
        $status, $seen ? 'current' : 'unknown', $ok ? 'OK' : 'unconfirmed', curl_errno($handle));
    if ($ok) exit(0);
}
exit(1);
