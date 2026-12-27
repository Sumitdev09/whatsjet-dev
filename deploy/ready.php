<?php

// Apache is internal. Exercise Laravel over HTTP without exposing a diagnostic API.
$domain = parse_url(getenv('APP_URL') ?: '', PHP_URL_HOST);
if (!$domain || !filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
    exit(1);
}
$context = stream_context_create(['http' => [
    'timeout' => 7, 'follow_location' => 0,
    'header' => "Host: {$domain}\r\nX-Forwarded-Proto: https\r\nConnection: close\r\n",
]]);
$body = @file_get_contents('http://127.0.0.1:10000/up', false, $context);
exit($body !== false && preg_match('~^HTTP/\S+ 200\b~', $http_response_header[0] ?? '') ? 0 : 1);
