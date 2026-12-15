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

// Generate smaller alternatives only for shipped artwork. Preserve PNG files
// for clients without WebP, and skip outputs which would increase traffic.
if (function_exists('imagewebp')) {
    foreach ([
        'outer-home/lw-masthead', 'outer-home/why-choose', 'outer-home/campaign-man',
        'outer-home/app-color-system', 'outer-home/ai-bot-integration', 'outer-home/payment',
        'outer-home/call-to-action-img', 'outer-home/aibot', 'outer-home/ai-timing',
        'outer-home/ai-general-setting', 'wa-message-bg-faded',
    ] as $image) {
        $path = $public.'imgs/'.$image;
        $png = imagecreatefrompng($path.'.png');
        if (!imageistruecolor($png)) {
            imagepalettetotruecolor($png);
        }
        imagesavealpha($png, true);
        ob_start();
        imagewebp($png, null, 90);
        $encoded = ob_get_clean();
        unset($png);
        if (str_starts_with($encoded, 'RIFF') && strlen($encoded) < filesize($path.'.png')) {
            file_put_contents($path.'.webp', $encoded);
            chmod($path.'.webp', 0644);
        }
    }
}
