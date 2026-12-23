<?php

namespace App\Support;

use Illuminate\Support\Str;

class Seo
{
    public static function title(string $title): string
    {
        return Str::contains($title, 'ExpersysOne') ? $title : $title.' — ExpersysOne';
    }

    public static function absolute(?string $path): ?string
    {
        return blank($path) ? null : url($path);
    }

    /**
     * Schema.org graph for the current page. Only facts shown on the site go in.
     *
     * @param  array<string, string|null>  $site
     * @param  array<string, string>  $breadcrumbs  label => url, home excluded
     * @param  array<string, mixed>|null  $article
     */
    public static function jsonLd(array $site, string $title, ?string $description, array $breadcrumbs = [], ?array $article = null): string
    {
        $home = url('/');
        $canonical = url()->current();

        $graph = [
            array_filter([
                '@type' => 'Organization',
                '@id' => $home.'#organization',
                'name' => 'ExpersysOne',
                'url' => $home,
                'logo' => self::absolute(Media::url($site['logo'] ?? null)),
                'email' => $site['email'] ?? null,
                'telephone' => $site['phone'] ?? null,
                'address' => filled($site['address'] ?? null)
                    ? ['@type' => 'PostalAddress', 'streetAddress' => $site['address'], 'addressCountry' => 'MY']
                    : null,
            ]),
            [
                '@type' => 'WebSite',
                '@id' => $home.'#website',
                'url' => $home,
                'name' => 'ExpersysOne',
                'inLanguage' => 'en',
                'publisher' => ['@id' => $home.'#organization'],
            ],
            array_filter([
                '@type' => 'WebPage',
                '@id' => $canonical.'#webpage',
                'url' => $canonical,
                'name' => $title,
                'description' => $description,
                'isPartOf' => ['@id' => $home.'#website'],
            ]),
        ];

        if ($breadcrumbs !== []) {
            $items = [['Home', $home]];

            foreach ($breadcrumbs as $label => $url) {
                $items[] = [$label, $url];
            }

            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_map(
                    fn (array $item, int $index): array => ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $item[0], 'item' => $item[1]],
                    $items,
                    array_keys($items),
                ),
            ];
        }

        if ($article !== null) {
            $graph[] = array_filter($article + [
                '@type' => 'TechArticle',
                'mainEntityOfPage' => ['@id' => $canonical.'#webpage'],
                'publisher' => ['@id' => $home.'#organization'],
                'author' => ['@id' => $home.'#organization'],
            ]);
        }

        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    }
}
