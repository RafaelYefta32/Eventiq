<?php

namespace App\Support;

class MediaUrl
{
    public const DEFAULT_PROFILE_PICTURE = 'https://res.cloudinary.com/w3mrvs8v/image/upload/v1798459574/eventiq/profilePicture/defaultpp.jpg';

    public static function url(string $folder, ?string $value): string
    {
        if ($folder === 'profilePicture' && (empty($value) || $value === 'defaultpp.jpg')) {
            return self::DEFAULT_PROFILE_PICTURE;
        }

        if (empty($value)) {
            return '';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset('/storage/' . trim($folder, '/') . '/' . ltrim($value, '/'));
    }
}
