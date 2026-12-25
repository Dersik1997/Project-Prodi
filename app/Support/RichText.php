<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class RichText
{
    private const ALLOWED_TAGS = [
        'p', 'h2', 'h3', 'h4', 'h5',
        'ul', 'ol', 'li',
        'strong', 'b', 'em', 'i', 'u',
        'blockquote', 'a', 'br', 'hr',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    private const DROP_WITH_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'svg', 'math',
        'noscript', 'template', 'form', 'input', 'textarea', 'select',
        'button', 'meta', 'link', 'base', 'title',
    ];

    public static function render(?string $content): string
    {
        if ($content === null || trim($content) === '') {
            return '';
        }

        $trimmed = trim($content);

        // Plain-text fallback (for seeded or legacy multi-line text)
        if (! preg_match('/<(p|h[2-5]|ul|ol|li|strong|b|em|i|u|blockquote|a|br|hr|table)\b/i', $trimmed)) {
            $paragraphs = preg_split('/\R{2,}/', $trimmed) ?: [$trimmed];
            $html = array_map(fn (string $p) => '<p>' . nl2br(e(trim($p))) . '</p>', $paragraphs);

            return implode("\n", $html);
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prevErrors = libxml_use_internal_errors(true);
        $wrapped = '<?xml encoding="UTF-8"><div id="richtext-root">' . $trimmed . '</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevErrors);

        $root = $dom->getElementById('richtext-root');
        if (! $root) {
            return '<p>' . nl2br(e(strip_tags($trimmed))) . '</p>';
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! ($child instanceof DOMElement)) {
                if ($child->nodeType === XML_COMMENT_NODE) {
                    $node->removeChild($child);
                }
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT_TAGS, true)) {
                $node->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            self::sanitizeAttributes($child, $tag);
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowedAttrs = [];

        if ($tag === 'a' && $element->hasAttribute('href')) {
            $rawHref = preg_replace('/[\x00-\x20\x7F]/u', '', html_entity_decode($element->getAttribute('href'), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '';
            if (preg_match('/^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i', $rawHref)) {
                $allowedAttrs['href'] = $rawHref;
                if (preg_match('/^https?:\/\//i', $rawHref)) {
                    $allowedAttrs['target'] = '_blank';
                    $allowedAttrs['rel'] = 'noopener noreferrer';
                }
            }
        }

        if (in_array($tag, ['th', 'td'], true)) {
            foreach (['colspan', 'rowspan'] as $spanAttr) {
                if ($element->hasAttribute($spanAttr) && ctype_digit($element->getAttribute($spanAttr))) {
                    $allowedAttrs[$spanAttr] = $element->getAttribute($spanAttr);
                }
            }
        }

        $attrNames = [];
        foreach ($element->attributes as $attr) {
            $attrNames[] = $attr->nodeName;
        }
        foreach ($attrNames as $name) {
            $element->removeAttribute($name);
        }
        foreach ($allowedAttrs as $name => $val) {
            $element->setAttribute($name, $val);
        }
    }
}
