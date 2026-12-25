<?php

namespace App\Support;

class SafeUrl
{
    public static function href(?string $url, string $fallback = '#'): string
    {
        if ($url === null) {
            return $fallback;
        }

        $clean = preg_replace('/[\x00-\x20\x7F]/u', '', trim($url)) ?? '';
        if ($clean === '') {
            return $fallback;
        }

        if (preg_match('/^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i', $clean)) {
            return $clean;
        }

        return $fallback;
    }

    public static function external(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $clean = preg_replace('/[\x00-\x20\x7F]/u', '', trim($url)) ?? '';
        if ($clean !== '' && preg_match('/^https?:\/\/.+/i', $clean)) {
            return $clean;
        }

        return null;
    }

    public static function mapEmbed(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        $clean = preg_replace('/[\x00-\x20\x7F]/u', '', trim($url)) ?? '';
        if ($clean !== '' && preg_match('/^https:\/\/(www\.)?(google\.[a-z.]+\/maps|maps\.google\.[a-z.]+|openstreetmap\.org)\//i', $clean)) {
            return $clean;
        }

        return null;
    }
}
