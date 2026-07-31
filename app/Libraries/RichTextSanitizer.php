<?php

declare(strict_types=1);

namespace App\Libraries;

use DOMDocument;
use DOMElement;

class RichTextSanitizer
{
    /**
     * @param list<string> $allowedTags
     */
    public function sanitize(string $html, array $allowedTags = []): string
    {
        $allowedTags = $allowedTags ?: cms_config()->allowedRichTextTags;

        $document = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="cms-root">' . $html . '</div>',
            LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED,
        );
        libxml_clear_errors();

        $root = $document->getElementById('cms-root');
        if (! $root instanceof DOMElement) {
            return '';
        }

        $this->sanitizeNode($root, $allowedTags);

        $output = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * @param list<string> $allowedTags
     */
    private function sanitizeNode(DOMElement $node, array $allowedTags): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tagName = strtolower($child->tagName);
            if (! in_array($tagName, $allowedTags, true)) {
                $this->unwrapElement($child);
                continue;
            }

            $this->sanitizeAttributes($child);
            $this->sanitizeNode($child, $allowedTags);
        }
    }

    private function sanitizeAttributes(DOMElement $element): void
    {
        $allowed = $element->tagName === 'a'
            ? ['href', 'title', 'target', 'rel']
            : [];

        foreach (iterator_to_array($element->attributes) as $attribute) {
            if (! in_array($attribute->name, $allowed, true)) {
                $element->removeAttribute($attribute->name);
            }
        }

        if ($element->tagName === 'a' && $element->hasAttribute('href')) {
            $href = trim($element->getAttribute('href'));
            if (! preg_match('~^(https?:|/|#)~i', $href)) {
                $element->removeAttribute('href');
            } else {
                $element->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    private function unwrapElement(DOMElement $element): void
    {
        $parent = $element->parentNode;
        if (! $parent) {
            return;
        }

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }
}
