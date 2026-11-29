<?php

/**
 * Sanitiza HTML permitido em textos institucionais (Sobre nós).
 */

/**
 * @return list<string>
 */
function html_allowed_tags(): array
{
    return ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'a', 'h3', 'h4', 'blockquote', 'hr', 'span', 'small', 'sub', 'sup'];
}

/**
 * @return array<string, true>
 */
function html_dropped_tags(): array
{
    return array_fill_keys(
        ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'textarea', 'button', 'link', 'meta', 'svg', 'math', 'noscript', 'template', 'video', 'audio', 'source', 'base'],
        true
    );
}

function html_sanitize_fragment(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    $previous = libxml_use_internal_errors(true);
    $document = new DOMDocument('1.0', 'UTF-8');
    $wrapped = '<?xml encoding="UTF-8"><div id="safe-html-root">' . $html . '</div>';
    $loaded = $document->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    if ($loaded === false) {
        return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    $root = $document->getElementById('safe-html-root');
    if (!$root instanceof DOMElement) {
        return '';
    }

    html_sanitize_element($root);

    $output = '';
    foreach (iterator_to_array($root->childNodes) as $child) {
        $output .= $document->saveHTML($child);
    }

    return trim($output);
}

function html_sanitize_element(DOMElement $element): void
{
    $allowed = array_fill_keys(html_allowed_tags(), true);
    $children = iterator_to_array($element->childNodes);

    foreach ($children as $child) {
        if ($child instanceof DOMComment) {
            $child->parentNode?->removeChild($child);
            continue;
        }

        if ($child instanceof DOMText) {
            continue;
        }

        if (!$child instanceof DOMElement) {
            $child->parentNode?->removeChild($child);
            continue;
        }

        $tag = strtolower($child->tagName);
        if (isset(html_dropped_tags()[$tag])) {
            $child->parentNode?->removeChild($child);
            continue;
        }
        if (!isset($allowed[$tag])) {
            html_unwrap_element($child);
            continue;
        }

        html_sanitize_attributes($child, $tag);
        html_sanitize_element($child);
    }
}

function html_unwrap_element(DOMElement $element): void
{
    $parent = $element->parentNode;
    if (!$parent) {
        return;
    }

    html_sanitize_element($element);

    while ($element->firstChild) {
        $parent->insertBefore($element->firstChild, $element);
    }
    $parent->removeChild($element);
}

function html_sanitize_attributes(DOMElement $element, string $tag): void
{
    $allowed = [
        'a' => ['href', 'title', 'rel', 'target'],
        'ol' => ['type', 'start'],
    ];
    $keep = $allowed[$tag] ?? [];

    $names = [];
    foreach ($element->attributes ?? [] as $attribute) {
        $names[] = $attribute->name;
    }

    foreach ($names as $name) {
        $key = strtolower($name);
        if (!in_array($key, $keep, true)) {
            $element->removeAttribute($name);
            continue;
        }

        $value = trim($element->getAttribute($name));
        if ($key === 'href') {
            $safe = html_sanitize_url($value);
            if ($safe === '') {
                $element->removeAttribute($name);
            } else {
                $element->setAttribute('href', $safe);
            }
            continue;
        }

        if ($key === 'target') {
            if ($value !== '_blank') {
                $element->removeAttribute($name);
            }
            continue;
        }

        if ($key === 'start' && (!ctype_digit($value) || (int) $value < 1)) {
            $element->removeAttribute($name);
        }
    }

    if ($tag === 'a' && strtolower($element->getAttribute('target')) === '_blank') {
        $element->setAttribute('rel', 'noopener noreferrer');
    }
}

function html_sanitize_url(string $url): string
{
    $url = trim(str_replace(["\r", "\n", "\0"], '', $url));
    if ($url === '') {
        return '';
    }
    if (str_starts_with($url, '#')) {
        return $url;
    }
    if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
        return $url;
    }

    $parts = parse_url($url);
    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
        return $url;
    }

    return '';
}
