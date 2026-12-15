<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\HtmlString;

class RichText
{
    public const string MODE_INLINE = 'inline';

    public const string MODE_BLOCK = 'block';

    public const string MODE_DOCUMENT = 'document';

    /**
     * Allowed CSS utility classes on inline <span> tags.
     *
     * @var list<string>
     */
    private const array ALLOWED_SPAN_CLASSES = [
        'fw-thin',
        'fw-light',
        'fw-normal',
        'fw-medium',
        'fw-semibold',
        'fw-bold',
        'small',
        'text-uppercase',
    ];

    /**
     * Sanitize user/admin HTML strictly against an allowlist for the requested profile.
     */
    public static function sanitize(?string $input, string $mode = self::MODE_BLOCK): string
    {
        if ($input === null) {
            return '';
        }

        $trimmed = trim($input);
        if ($trimmed === '') {
            return '';
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", $trimmed);

        // Plain-text input (no HTML tags): keep plain text intact in storage, or convert cleanly on render
        if (! str_contains($normalized, '<')) {
            return $normalized;
        }

        $allowedTags = self::allowedTagsFor($mode);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previousLibxml = libxml_use_internal_errors(true);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__rt_root__">'
            .$normalized
            .'</div></body></html>';

        $doc->loadHTML('<?xml encoding="UTF-8">'.$wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxml);

        $root = $doc->getElementById('__rt_root__');
        if (! $root instanceof DOMElement) {
            return strip_tags($normalized);
        }

        $html = self::serializeChildren($root, $allowedTags, $mode);

        if ($mode === self::MODE_INLINE) {
            $html = preg_replace('/^(?:<br>\s*)+|(?:<br>\s*)+$/i', '', $html) ?? $html;
            $html = preg_replace('/(?:<br>\s*){3,}/i', '<br><br>', $html) ?? $html;
        }

        return trim($html);
    }

    /**
     * Render stored text or rich HTML safely into an HtmlString.
     * Plain text without tags is automatically formatted (newlines -> <br> or <p>).
     */
    public static function render(?string $value, string $mode = self::MODE_BLOCK): HtmlString
    {
        if ($value === null || trim($value) === '') {
            return new HtmlString('');
        }

        $normalized = str_replace(["\r\n", "\r"], "\n", trim($value));

        if (! str_contains($normalized, '<')) {
            if ($mode === self::MODE_INLINE) {
                return new HtmlString(str_replace("\n", '<br>', e($normalized)));
            }

            $paragraphs = preg_split("/\n{2,}/", $normalized) ?: [$normalized];
            $html = implode('', array_map(
                static fn (string $p): string => '<p>'.str_replace("\n", '<br>', e(trim($p))).'</p>',
                array_filter($paragraphs, static fn (string $p): bool => trim($p) !== ''),
            ));

            return new HtmlString($html);
        }

        return new HtmlString(self::sanitize($normalized, $mode));
    }

    public static function inline(?string $value): HtmlString
    {
        return self::render($value, self::MODE_INLINE);
    }

    public static function block(?string $value): HtmlString
    {
        return self::render($value, self::MODE_BLOCK);
    }

    public static function document(?string $value): HtmlString
    {
        return self::render($value, self::MODE_DOCUMENT);
    }

    /**
     * Extract clean single-line plain text (suitable for alt, aria-label, or table previews).
     */
    public static function plainText(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        $withSpaces = preg_replace('/<br\s*\/?>|<\/(p|div|li|h[1-6])>/i', ' ', $value) ?? $value;
        $stripped = html_entity_decode(strip_tags($withSpaces), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $stripped) ?? $stripped);
    }

    /**
     * @return list<string>
     */
    private static function allowedTagsFor(string $mode): array
    {
        return match ($mode) {
            self::MODE_INLINE => ['strong', 'em', 'br', 'span'],
            self::MODE_DOCUMENT => ['h2', 'h3', 'h4', 'p', 'br', 'strong', 'em', 'ul', 'ol', 'li', 'a', 'span'],
            default => ['p', 'br', 'strong', 'em', 'ul', 'ol', 'li', 'a', 'span'],
        };
    }

    /**
     * @param  list<string>  $allowedTags
     */
    private static function serializeChildren(DOMNode $parent, array $allowedTags, string $mode): string
    {
        $output = '';

        foreach ($parent->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $output .= htmlspecialchars($child->nodeValue ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Drop dangerous/non-content elements completely along with their subtree
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'noscript', 'template', 'form', 'input', 'textarea', 'button'], true)) {
                continue;
            }

            // Normalize legacy formatting tags
            if ($tag === 'b') {
                $tag = 'strong';
            } elseif ($tag === 'i') {
                $tag = 'em';
            }

            if ($tag === 'br') {
                $output .= '<br>';

                continue;
            }

            $inner = self::serializeChildren($child, $allowedTags, $mode);

            // In inline mode, convert block elements (<p>, <div>, <li>) into <br>-separated inline content
            if ($mode === self::MODE_INLINE && in_array($tag, ['p', 'div', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true)) {
                if (trim($inner) !== '') {
                    if ($output !== '' && ! str_ends_with($output, '<br>')) {
                        $output .= '<br>';
                    }
                    $output .= $inner;
                }

                continue;
            }

            // In block/document mode, normalize bare <div> blocks into <p>
            if ($mode !== self::MODE_INLINE && $tag === 'div') {
                if (trim($inner) !== '') {
                    $output .= '<p>'.$inner.'</p>';
                }

                continue;
            }

            if (! in_array($tag, $allowedTags, true)) {
                $output .= $inner;

                continue;
            }

            $attrs = self::sanitizeAttributes($child, $tag);

            if ($tag === 'span' && $attrs === '') {
                $output .= $inner;

                continue;
            }

            if ($tag === 'a' && $attrs === '') {
                $output .= $inner;

                continue;
            }

            $output .= '<'.$tag.$attrs.'>'.$inner.'</'.$tag.'>';
        }

        return $output;
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): string
    {
        if ($tag === 'span') {
            $classAttr = trim($element->getAttribute('class'));
            if ($classAttr === '') {
                return '';
            }

            $tokens = preg_split('/\s+/', $classAttr) ?: [];
            $safeClasses = array_values(array_intersect($tokens, self::ALLOWED_SPAN_CLASSES));

            if ($safeClasses === []) {
                return '';
            }

            return ' class="'.htmlspecialchars(implode(' ', $safeClasses), ENT_QUOTES, 'UTF-8').'"';
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));
            if (! self::isSafeHref($href)) {
                return '';
            }

            $attrString = ' href="'.htmlspecialchars($href, ENT_QUOTES, 'UTF-8').'"';
            $isExternal = preg_match('/^https?:\/\//i', $href) === 1;
            $target = strtolower(trim($element->getAttribute('target')));

            if ($target === '_blank' || $isExternal) {
                $attrString .= ' target="_blank" rel="noopener noreferrer"';
            }

            return $attrString;
        }

        return '';
    }

    private static function isSafeHref(string $href): bool
    {
        if ($href === '' || str_contains($href, "\0")) {
            return false;
        }

        if (str_starts_with($href, '/') && ! str_starts_with($href, '//')) {
            return true;
        }

        return preg_match('/^(https?:\/\/|mailto:|tel:)/i', $href) === 1;
    }
}
