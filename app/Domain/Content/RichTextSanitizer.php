<?php

namespace App\Domain\Content;

use DOMDocument;
use DOMElement;
use DOMNode;

final class RichTextSanitizer
{
    /**
     * @var list<string>
     */
    private const ALLOWED = [
        'p', 'br', 'strong', 'em', 'u', 's', 'code', 'h2', 'h3', 'ul', 'ol', 'li', 'blockquote', 'a',
    ];

    public function clean(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="suk-root">'.$html.'</div>', LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('suk-root');

        if (! $root instanceof DOMElement) {
            return '';
        }

        $this->cleanChildren($root);

        $result = '';

        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return trim($result);
    }

    private function cleanChildren(DOMNode $node): void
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

            if (! in_array($tag, self::ALLOWED, true)) {
                while ($child->firstChild !== null) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                $this->cleanChildren($node);

                return;
            }

            $href = $child->getAttribute('href');
            $align = $child->getAttribute('style');
            while ($child->attributes->length > 0) {
                $child->removeAttribute($child->attributes->item(0)->name);
            }

            if ($tag === 'a' && preg_match('/^(https?:|mailto:)/i', trim($href)) === 1 && preg_match('/^javascript\s*:/i', trim($href)) !== 1) {
                $child->setAttribute('href', trim($href));
            }

            if (in_array($tag, ['p', 'h2', 'h3'], true) && preg_match('/text-align\s*:\s*(left|center|right)/i', $align, $match) === 1) {
                $child->setAttribute('style', 'text-align: '.strtolower($match[1]));
            }

            $this->cleanChildren($child);
        }
    }
}
