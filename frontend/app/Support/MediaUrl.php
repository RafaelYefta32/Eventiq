<?php

namespace App\Support;

class MediaUrl
{
    public static function url(string $folder, ?string $value): string
    {
        if (empty($value)) {
            return '';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset('/storage/' . trim($folder, '/') . '/' . ltrim($value, '/'));
    }
}
