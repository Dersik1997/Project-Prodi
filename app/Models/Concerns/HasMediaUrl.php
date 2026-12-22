<?php

namespace App\Models\Concerns;

trait HasMediaUrl
{
    public function resolveMediaUrl(?string $path, string $fallback = 'assets/img/hero/ummi-campus.jpg'): string
    {
        $target = trim((string) ($path ?: $fallback));

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return $target;
        }

        return asset(ltrim($target, '/'));
    }
}
