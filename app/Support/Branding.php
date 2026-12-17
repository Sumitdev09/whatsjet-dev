<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Central branding only. Individual vendor logos are managed separately. */
final class Branding
{
    public const SLOTS = ['logo', 'small_logo', 'favicon', 'dark_theme_logo', 'dark_theme_small_logo', 'dark_theme_favicon'];
    public const PREFIX = 'jet_brand_png_';

    public static function binaryKeys(): array
    {
        return array_map(static fn ($key) => self::PREFIX . $key, self::SLOTS);
    }

    public static function custom(string $slot): bool
    {
        $file = getAppSettings($slot . '_name');
        return $file && $file !== configItem($slot . '_name');
    }

    public static function showName(): bool
    {
        $setting = getAppSettings('brand_display');
        return $setting === 'both' || (!self::custom('logo') && !self::custom('dark_theme_logo'));
    }

    public static function url(string $slot): string
    {
        $dark = str_starts_with($slot, 'dark_theme_');
        $base = $dark ? substr($slot, 11) : $slot;
        $fallback = match ($base) {
            'favicon' => ['favicon', 'small_logo', 'logo'],
            'small_logo' => ['small_logo', 'logo', 'favicon'],
            default => ['logo', 'small_logo'],
        };
        foreach ($fallback as $type) {
            foreach ($dark ? ['dark_theme_' . $type, $type] : [$type, 'dark_theme_' . $type] as $key) {
                if (!self::custom($key)) {
                    continue;
                }
                $file = getAppSettings($key . '_name');
                if (preg_match('/^wj-([a-f0-9]{64})\.png$/D', $file, $match)) {
                    return url('brand-assets/' . $key . '/' . $match[1] . '.png');
                }
                // Retain existing images on installations with a persistent media disk.
                $path = getPathByKey($key) . '/' . $file;
                if (config('filesystems.default') !== 'public-media-storage' || is_file(public_path($path))) {
                    return getMediaUrl($path);
                }
            }
        }
        return asset('imgs/jet/mark.svg');
    }

    public static function normalize(UploadedFile $file, string $slot): string
    {
        $invalid = static fn () => ValidationException::withMessages([
            $slot => 'Choose a valid PNG, JPEG or WebP image up to 2 MB and 3000 pixels per side.',
        ]);
        if (!$file->isValid() || $file->getSize() > 2097152) {
            throw $invalid();
        }
        $info = @getimagesize($file->getPathname());
        if (!$info || !in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_WEBP], true)
            || min($info[0], $info[1]) < 1 || max($info[0], $info[1]) > 3000) {
            throw $invalid();
        }
        $source = @imagecreatefromstring($file->getContent());
        if (!$source) {
            throw $invalid();
        }
        $max = str_ends_with($slot, 'favicon') ? 96 : (str_ends_with($slot, 'small_logo') ? 192 : 640);
        $scale = min(1, $max / max($info[0], $info[1]));
        $width = max(1, (int) round($scale * $info[0]));
        $height = max(1, (int) round($scale * $info[1]));
        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagecopyresampled($image, $source, 0, 0, 0, 0, $width, $height, $info[0], $info[1]);
        ob_start();
        try {
            imagepng($image, null, 6);
            $png = ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (!$png) {
            throw $invalid();
        }
        return $png;
    }

    /** Store only small, normalized copies. The ephemeral web filesystem can be replaced safely. */
    public static function save(string $name, string $display, array $images): void
    {
        $changes = ['name' => $name, 'brand_display' => $display];
        foreach (self::SLOTS as $slot) {
            if (array_key_exists($slot, $images)) {
                $png = $images[$slot];
                $changes[$slot . '_name'] = $png === null ? '' : 'wj-' . hash('sha256', $png) . '.png';
                $changes[self::PREFIX . $slot] = $png === null ? '' : base64_encode($png);
            }
        }
        DB::transaction(static function () use ($changes) {
            $now = now();
            $keys = DB::table('configurations')->whereIn('name', array_keys($changes))->lockForUpdate()->pluck('name')->all();
            foreach ($changes as $key => $value) {
                $row = ['value' => $value, 'data_type' => 1, 'updated_at' => $now];
                if (in_array($key, $keys, true)) {
                    DB::table('configurations')->where('name', $key)->update($row);
                } else {
                    DB::table('configurations')->insert($row + ['name' => $key, 'created_at' => $now]);
                }
            }
        });
        emptyFlashCache('app_setting_all');
    }
}
