<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

final class InspirationHtml
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'ul', 'ol', 'li', 'a', 'h2', 'h3', 'h4',
        'blockquote', 'figure', 'figcaption', 'div', 'span', 'img', 'hr',
    ];

    public static function sanitize(?string $html): string
    {
        if (! $html) {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="inspiration-content">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('inspiration-content');
        if (! $root) {
            return '';
        }

        self::clean($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return $output;
    }

    /** @return list<string> */
    public static function imageUrls(?string $html): array
    {
        if (! $html) {
            return [];
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $urls = [];
        foreach ($document->getElementsByTagName('img') as $image) {
            $src = trim($image->getAttribute('src'));
            if (self::isSafeUrl($src)) {
                $urls[] = $src;
            }
        }

        return array_values(array_unique($urls));
    }

    private static function clean(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'video', 'audio'], true)) {
                    $parent->removeChild($child);
                } else {
                    while ($child->firstChild) {
                        $parent->insertBefore($child->firstChild, $child);
                    }
                    $parent->removeChild($child);
                }
                continue;
            }

            $safeAttributes = [];
            if ($tag === 'a') {
                $href = trim($child->getAttribute('href'));
                if (self::isSafeUrl($href)) {
                    $safeAttributes['href'] = $href;
                }
            } elseif ($tag === 'img') {
                $src = trim($child->getAttribute('src'));
                if (! self::isSafeUrl($src)) {
                    $parent->removeChild($child);
                    continue;
                }
                $safeAttributes['src'] = $src;
                $safeAttributes['alt'] = trim($child->getAttribute('alt'));
                foreach (['width', 'height'] as $dimension) {
                    $value = $child->getAttribute($dimension);
                    if (ctype_digit($value) && (int) $value > 0 && (int) $value <= 10000) {
                        $safeAttributes[$dimension] = (string) (int) $value;
                    }
                }
                $safeAttributes['loading'] = 'lazy';
                $safeAttributes['decoding'] = 'async';
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $child->removeAttribute($attribute->name);
            }
            foreach ($safeAttributes as $name => $value) {
                if ($name !== 'src' || $value !== '') {
                    $child->setAttribute($name, $value);
                }
            }
            if ($tag === 'a' && isset($safeAttributes['href'])) {
                $child->setAttribute('rel', 'nofollow noopener noreferrer');
            }

            self::clean($child);
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        return (bool) preg_match('/^(https?:\/\/|\/|#|mailto:)/i', $url);
    }
}
