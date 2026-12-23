<?php

namespace App\Support;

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

    /** Vector artwork is shown bare, without the window frame used for screenshots. */
    public static function isIllustration(?string $path): bool
    {
        return Str::endsWith(Str::lower((string) $path), '.svg');
    }

    public static function isVideo(?string $path): bool
    {
        return Str::endsWith(Str::lower((string) $path), ['.mp4', '.webm']);
    }
}
