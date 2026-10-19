<?php

declare(strict_types=1);

namespace App\Domain\Faq;

use DOMDocument;
use DOMElement;
use DOMNode;

final class FaqHtml
{
    /** @var list<string> */
    private const ALLOWED = [
        'p', 'br', 'strong', 'em', 'u', 's', 'code', 'h2', 'h3', 'ul', 'ol', 'li', 'blockquote', 'a',
    ];

    /** @var list<string> */
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form'];

    public function clean(string $html): string
    {
        $html = trim($html);

        if ($html === '') {
            return '';
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $body = $document->getElementsByTagName('body')->item(0);

        if (! $body instanceof DOMElement) {
            return '';
        }

        $this->walk($body);
        $clean = '';

        foreach ($body->childNodes as $child) {
            $clean .= $document->saveHTML($child);
        }

        return trim($clean);
    }

    public function plain(string $html): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags($this->clean($html))) ?? '');
    }

    private function walk(DOMNode $node): void
    {
        $children = [];

        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                if ($child->nodeType !== XML_TEXT_NODE) {
                    $node->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP, true)) {
                $node->removeChild($child);

                continue;
            }

            if (! in_array($tag, self::ALLOWED, true)) {
                while ($child->firstChild instanceof DOMNode) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                $this->walk($node);

                return;
            }

            $this->attributes($child);
            $this->walk($child);
        }
    }

    private function attributes(DOMElement $element): void
    {
        $href = $element->getAttribute('href');
        $align = strtolower($element->getAttribute('style'));

        while ($element->attributes->length > 0) {
            $element->removeAttribute($element->attributes->item(0)->name ?? '');
        }

        if (strtolower($element->tagName) === 'a') {
            $safe = $this->href($href);

            if ($safe !== null) {
                $element->setAttribute('href', $safe);
                $element->setAttribute('rel', 'noopener noreferrer');
            }
        }

        if (in_array(strtolower($element->tagName), ['p', 'h2', 'h3'], true) && preg_match('/text-align\s*:\s*(left|center|right)/i', $align, $match) === 1) {
            $element->setAttribute('style', 'text-align: '.strtolower($match[1]));
        }
    }

    private function href(string $value): ?string
    {
        $href = trim(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        if ($href === '' || preg_match('/[\s\x00-\x1f]/', $href) === 1) {
            return null;
        }

        if (preg_match('/^(https?:\/\/|mailto:)/i', $href) !== 1) {
            return null;
        }

        if (preg_match('/^(javascript|data|vbscript)\s*:/i', $href) === 1) {
            return null;
        }

        return $href;
    }
}
