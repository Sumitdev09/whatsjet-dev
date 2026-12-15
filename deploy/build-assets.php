<?php

// The Docker image has immutable application assets. Keep the existing URL
// signatures without hashing over a megabyte of JS and CSS on each page.
$public = dirname(__DIR__).'/public/';
$hashes = [];
foreach (['dist', 'argon', 'static-assets'] as $root) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($public.$root, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file->isFile() && in_array($file->getExtension(), ['css', 'js'], true)) {
            $hashes[substr($file->getPathname(), strlen($public))] = sha1_file($file->getPathname());
        }
    }
}
if (!file_put_contents(__DIR__.'/asset-hashes.php', "<?php\nreturn ".var_export($hashes, true).";\n")) {
    throw new RuntimeException('Could not build the asset manifest.');
}
