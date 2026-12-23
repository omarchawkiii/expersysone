<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://', '/']) ? $path : '/storage/'.$path;
    }

    /**
     * Intrinsic width and height of a local image, so the browser can reserve its place.
     *
     * @return array{0: int, 1: int}|null
     */
    public static function dimensions(?string $url): ?array
    {
        $path = match (true) {
            Str::startsWith((string) $url, '/storage/') => Storage::disk('public')->path(Str::after($url, '/storage/')),
            Str::startsWith((string) $url, '/art-light/') => public_path(ltrim($url, '/')),
            default => null,
        };

        if ($path === null || ! is_file($path)) {
            return null;
        }

        if (self::isIllustration($path)) {
            return preg_match('/viewBox="[-\d.]+ [-\d.]+ ([\d.]+) ([\d.]+)"/', (string) file_get_contents($path, length: 600), $box)
                ? [(int) $box[1], (int) $box[2]]
                : null;
        }

        $size = self::isVideo($path) ? false : @getimagesize($path);

        return $size ? [$size[0], $size[1]] : null;
    }

    /** Vector artwork is shown bare, without the window frame used for screenshots. */
    public static function isIllustration(?string $path): bool
    {
        return Str::endsWith(Str::lower((string) $path), '.svg');
    }

    /** Light-theme drawing of a bundled illustration, if there is one. */
    public static function lightVariant(?string $path): ?string
    {
        if (! self::isIllustration($path)) {
            return null;
        }

        $file = 'art-light/'.basename((string) $path);

        return is_file(public_path($file)) ? '/'.$file : null;
    }

    public static function isVideo(?string $path): bool
    {
        return Str::endsWith(Str::lower((string) $path), ['.mp4', '.webm']);
    }
}
