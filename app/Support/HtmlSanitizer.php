<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'ul', 'ol', 'li',
        'blockquote', 'pre', 'code',
        'a', 'img',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'hr', 'figure', 'figcaption', 'div', 'span', 'iframe',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'class', 'loading'],
        'iframe' => ['src', 'title', 'width', 'height', 'allowfullscreen', 'loading'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
        'code' => ['class'],
        'pre' => ['class'],
        'div' => ['class'],
        'span' => ['class'],
        'p' => ['class'],
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<div id="__sanitize_root__">' . mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8') . '</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $dom->getElementById('__sanitize_root__');
        if (!$root) {
            return strip_tags($html);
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
        if (!$node->hasChildNodes()) {
            return;
        }

        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'input', 'button', 'svg', 'math'], true)) {
                    $node->removeChild($child);
                    continue;
                }

                if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                    self::sanitizeNode($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                $allowedForTag = self::ALLOWED_ATTRS[$tag] ?? [];
                $attrsToRemove = [];
                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->nodeName);
                    if (str_starts_with($attrName, 'on') || !in_array($attrName, $allowedForTag, true)) {
                        $attrsToRemove[] = $attr->nodeName;
                        continue;
                    }

                    $val = trim($attr->nodeValue);
                    if (in_array($attrName, ['href', 'src'], true)) {
                        if ($tag === 'iframe' && !preg_match('#^https://(www\.youtube\.com/embed/|player\.vimeo\.com/video/)#i', $val)) {
                            $attrsToRemove[] = $attr->nodeName;
                            continue;
                        }
                        if (preg_match('/^\s*(javascript|data|vbscript):/i', $val)) {
                            $attrsToRemove[] = $attr->nodeName;
                            continue;
                        }
                    }
                }

                foreach ($attrsToRemove as $rm) {
                    $child->removeAttribute($rm);
                }

                if ($tag === 'iframe' && !$child->hasAttribute('src')) {
                    $node->removeChild($child);
                    continue;
                }

                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }

                self::sanitizeNode($child);
            }
        }
    }
}
