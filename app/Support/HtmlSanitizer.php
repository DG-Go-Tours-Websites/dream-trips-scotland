<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Cleans rich text typed or pasted in the admin before it is stored, because it is later
 * printed without escaping. Only simple formatting and safe links survive.
 */
class HtmlSanitizer
{
    private const ALLOWED = ['p', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'strong', 'em', 'a', 'br', 'blockquote'];

    private const RENAME = ['b' => 'strong', 'i' => 'em', 'h1' => 'h2', 'h5' => 'h4', 'h6' => 'h4', 'div' => 'p'];

    /** Removed together with everything inside them. */
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'noscript', 'template', 'meta', 'link', 'title'];

    public static function clean(?string $html): ?string
    {
        if ($html === null || trim(strip_tags($html)) === '') {
            return null;
        }

        $source = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $source->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>', LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $source->getElementsByTagName('body')->item(0);

        return $body ? trim(self::children($body)) : null;
    }

    private static function children(DOMNode $node): string
    {
        $out = '';
        foreach ($node->childNodes as $child) {
            $out .= self::node($child);
        }

        return $out;
    }

    /** Rebuilds the markup from scratch, so no attribute or tag is copied across by accident. */
    private static function node(DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE || $node->nodeType === XML_CDATA_SECTION_NODE) {
            return htmlspecialchars($node->textContent, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        if (! $node instanceof DOMElement) {
            return ''; // comments and processing instructions
        }

        $tag = strtolower($node->nodeName);
        if (in_array($tag, self::DROP, true)) {
            return '';
        }

        $tag = self::RENAME[$tag] ?? $tag;
        $inner = self::children($node);

        // A "div" that only wraps other blocks must not become a paragraph around them.
        if ($tag === 'p' && preg_match('/<(p|h[2-4]|ul|ol|blockquote)\b/', $inner)) {
            return $inner;
        }

        if (! in_array($tag, self::ALLOWED, true)) {
            return $inner;
        }

        if ($tag === 'br') {
            return '<br>';
        }

        if (trim($inner) === '') {
            return $inner;
        }

        if ($tag === 'a') {
            $href = trim($node->getAttribute('href'));

            return preg_match('~^(https?://|mailto:|tel:|/(?!/)|#)~i', $href)
                ? '<a href="'.htmlspecialchars($href, ENT_QUOTES, 'UTF-8').'">'.$inner.'</a>'
                : $inner;
        }

        $break = in_array($tag, ['p', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote'], true) ? "\n" : '';

        return "<{$tag}>{$inner}</{$tag}>{$break}";
    }
}
