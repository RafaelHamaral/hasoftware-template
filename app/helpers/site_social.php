<?php

/**
 * @return list<array{label: string, url: string}>
 */
function site_social_links(array $contato): array
{
    $map = [
        'instagram' => 'Instagram',
        'linkedin' => 'LinkedIn',
        'facebook' => 'Facebook',
    ];
    $links = [];
    foreach ($map as $key => $label) {
        $url = site_social_sanitize_url((string) ($contato[$key] ?? ''));
        if ($url === '') {
            continue;
        }
        $links[] = ['label' => $label, 'url' => $url];
    }

    return $links;
}

function site_social_sanitize_url(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '' || strlen($raw) > 500) {
        return '';
    }
    if (preg_match('#^https://#i', $raw) !== 1) {
        return '';
    }

    return $raw;
}
