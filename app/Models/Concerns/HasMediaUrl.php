<?php

namespace App\Models\Concerns;

trait HasMediaUrl
{
    public function resolveMediaUrl(?string $path, string $fallback = 'assets/img/hero/ummi-campus.jpg'): string
    {
        $raw = trim((string) ($path ?: $fallback));
        $target = preg_replace('/[\x00-\x1F\x7F]/u', '', $raw) ?? '';

        if ($target === '' || str_contains($target, '..')) {
            return asset($fallback);
        }

        if (preg_match('/^https?:\/\/.+/i', $target)) {
            return $target;
        }

        if (preg_match('/^[a-z0-9+\-.]+:/i', $target)) {
            return asset($fallback);
        }

        return asset(ltrim($target, '/'));
    }
}
