<?php

use App\Models\HelpArticle;
use App\Models\Page;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->seed(SiteContentSeeder::class);
});

it('gives every indexable page a unique title, description, one h1 and valid structured data', function () {
    $paths = Page::pluck('slug')->map(fn ($slug) => $slug === 'home' ? '/' : "/{$slug}")
        ->push('/help-center', '/help-center/spotlight-tms')
        ->merge(HelpArticle::pluck('slug')->map(fn ($slug) => "/help-center/spotlight-tms/{$slug}"));

    $titles = [];
    $descriptions = [];

    foreach ($paths as $path) {
        $html = $this->get($path)->assertOk()->getContent();

        preg_match('#<title>(.*?)</title>#s', $html, $title);
        preg_match('#<meta name="description" content="(.*?)">#s', $html, $description);
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $json);

        $titles[] = $title[1];
        $descriptions[] = $description[1];

        expect(substr_count($html, '<h1'))->toBe(1, "h1 count on {$path}")
            ->and($html)->toContain('<link rel="canonical" href="'.url($path === '/' ? '' : $path).'">')
            ->and($html)->not->toContain('name="robots"')
            ->and(json_decode($json[1], true)['@graph'])->not->toBeEmpty();
    }

    expect(array_unique($titles))->toHaveCount(count($paths))
        ->and(array_unique($descriptions))->toHaveCount(count($paths));
});

it('publishes robots.txt and a sitemap with dates', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.url('sitemap.xml'))->assertSee('Disallow: /admin');
    $this->get('/sitemap.xml')->assertOk()->assertSee('<lastmod>', false);
});

it('keeps the addresses of the former site alive', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/about-us__', '/about-expersysone'],
    ['/pricing-plans', '/pricing'],
    ['/landing', '/'],
    ['/help-center-old', '/help-center'],
    ['/wp-sitemap.xml', '/sitemap.xml'],
    ['/home', '/'],
]);

it('keeps error pages and staging copies out of search engines', function () {
    $this->get('/nope')->assertNotFound()->assertSee('noindex', false)->assertDontSee('rel="canonical"', false);

    config(['seo.noindex' => true]);

    $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('noindex', false);
});

it('describes help article images', function () {
    $article = HelpArticle::where('slug', 'tms-dashboard')->sole();

    preg_match_all('/<img[^>]*>/', $article->rendered()['html'], $images);

    expect($images[0])->not->toBeEmpty()
        ->each->toContain('alt="SpotLight TMS', 'loading="lazy"');
});
