<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class BlogHtml
{
    /**
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'h2', 'h3', 'h4', 'p', 'br', 'ul', 'ol', 'li', 'a', 'img',
        'blockquote', 'strong', 'em', 'b', 'i', 'u', 's', 'sup', 'sub',
        'figure', 'figcaption', 'hr', 'div', 'span', 'section',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'pre', 'code', 'iframe', 'video', 'source',
    ];

    /**
     * @var list<string>
     */
    private static array $usedIds = [];

    public static function sanitize(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        self::$usedIds = [];

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><html><body><div id="blog-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('blog-root');
        if (! $root instanceof DOMElement) {
            return '';
        }

        self::cleanNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * @return list<array{id: string, text: string, level: int}>
     */
    public static function outline(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><html><body><div id="blog-root">'.$html.'</div></body></html>',
            LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('blog-root');
        if (! $root instanceof DOMElement) {
            return [];
        }

        $items = [];
        foreach ($root->getElementsByTagName('*') as $element) {
            if (! $element instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($element->tagName);
            if (! in_array($tag, ['h2', 'h3'], true)) {
                continue;
            }
            $text = trim(preg_replace('/\s+/', ' ', $element->textContent) ?? '');
            if ($text === '') {
                continue;
            }
            $id = $element->getAttribute('id') ?: Str::slug($text);
            $items[] = [
                'id' => $id,
                'text' => $text,
                'level' => (int) substr($tag, 1),
            ];
        }

        return $items;
    }

    public static function excerptFrom(string $html, int $limit = 160): string
    {
        return str(strip_tags($html))->squish()->limit($limit)->toString();
    }

    public static function readingMinutes(string $html): int
    {
        $words = str_word_count(strip_tags($html));

        return max(1, (int) ceil($words / 200));
    }

    private static function cleanNode(DOMNode $node): void
    {
        $remove = [];

        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'input', 'button'], true)) {
                    $child->parentNode?->removeChild($child);

                    continue;
                }
                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    $remove[] = $child;

                    continue;
                }

                self::cleanAttributes($child, $tag);
                self::cleanNode($child);
            }
        }

        foreach ($remove as $child) {
            while ($child->firstChild) {
                $node->insertBefore($child->firstChild, $child);
            }
            $node->removeChild($child);
        }
    }

    private static function cleanAttributes(DOMElement $element, string $tag): void
    {
        $keep = match ($tag) {
            'a' => ['href', 'title', 'rel', 'target', 'id', 'class'],
            'img' => ['src', 'alt', 'width', 'height', 'class', 'id'],
            'iframe' => ['src', 'width', 'height', 'allow', 'allowfullscreen', 'title', 'class'],
            'video' => ['src', 'controls', 'width', 'height', 'poster', 'class'],
            'source' => ['src', 'type'],
            'td', 'th' => ['colspan', 'rowspan', 'class'],
            'table' => ['class'],
            'h2', 'h3', 'h4' => ['id', 'class'],
            'div', 'span', 'section', 'p', 'blockquote', 'ul', 'ol', 'li', 'pre', 'code' => ['id', 'class'],
            default => ['class', 'id'],
        };

        $remove = [];
        foreach ($element->attributes ?? [] as $attribute) {
            $name = strtolower($attribute->name);
            if (! in_array($name, $keep, true) || str_starts_with($name, 'on')) {
                $remove[] = $name;
            }
        }
        foreach ($remove as $name) {
            $element->removeAttribute($name);
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));
            if ($href === '' || preg_match('/^\s*javascript:/i', $href) === 1) {
                $element->removeAttribute('href');
            }
            $element->setAttribute('rel', 'noopener noreferrer');
            if (str_starts_with($href, 'http')) {
                $element->setAttribute('target', '_blank');
            }
        }

        if ($tag === 'img') {
            $src = trim($element->getAttribute('src'));
            if ($src === '' || preg_match('/^\s*javascript:/i', $src) === 1) {
                $element->parentNode?->removeChild($element);

                return;
            }
            if (! $element->hasAttribute('alt')) {
                $element->setAttribute('alt', '');
            }
        }

        if ($tag === 'iframe') {
            $src = trim($element->getAttribute('src'));
            $allowed = preg_match('#^(https:)?//(www\.)?(youtube\.com|youtube-nocookie\.com|player\.vimeo\.com)/#i', $src) === 1;
            if (! $allowed) {
                $element->parentNode?->removeChild($element);

                return;
            }
            $element->setAttribute('loading', 'lazy');
        }

        if (in_array($tag, ['h2', 'h3', 'h4'], true)) {
            $text = trim(preg_replace('/\s+/', ' ', $element->textContent) ?? '');
            $base = $element->getAttribute('id') !== '' ? Str::slug($element->getAttribute('id')) : Str::slug($text);
            if ($base === '') {
                $base = $tag;
            }
            $id = $base;
            $i = 2;
            while (in_array($id, self::$usedIds, true)) {
                $id = $base.'-'.$i;
                $i++;
            }
            self::$usedIds[] = $id;
            $element->setAttribute('id', $id);
        }
    }
}
