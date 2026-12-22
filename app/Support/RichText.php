<?php

namespace App\Support;

class RichText
{
    private const ALLOWED_TAGS = '<p><h2><h3><h4><h5><ul><ol><li><strong><b><em><i><u><blockquote><a><br><hr><table><thead><tbody><tr><th><td>';

    public static function render(?string $content): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        $trimmed = trim($content);

        // Plain-text fallback (for seeded or legacy multi-line text)
        if (! preg_match('/<(p|h[2-5]|ul|ol|li|strong|b|em|i|u|blockquote|a|br|table)\b/i', $trimmed)) {
            $paragraphs = preg_split('/\R{2,}/', $trimmed) ?: [$trimmed];
            $html = array_map(fn (string $p) => '<p>' . nl2br(e(trim($p))) . '</p>', $paragraphs);

            return implode("\n", $html);
        }

        // Sanitize rich HTML from dashboard editor
        $clean = strip_tags($trimmed, self::ALLOWED_TAGS);

        // Strip inline event handlers (onclick, onerror, onload, etc.) and style/script attributes
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;

        // Sanitize anchor tags: allow only http, https, mailto, tel, or relative paths
        $clean = preg_replace_callback('/<a\b([^>]*)>/i', function (array $matches): string {
            $attrs = $matches[1];
            if (preg_match('/href\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $attrs, $hrefMatch)) {
                $url = trim($hrefMatch[1] ?: ($hrefMatch[2] ?: ($hrefMatch[3] ?? '')));
                if (preg_match('/^(https?:\/\/|mailto:|tel:|\/|#)/i', $url)) {
                    $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
                    $target = str_starts_with(strtolower($url), 'http') ? ' target="_blank" rel="noopener noreferrer"' : '';

                    return '<a href="' . $safeUrl . '"' . $target . '>';
                }
            }

            return '<a>';
        }, $clean) ?? $clean;

        return $clean;
    }
}
