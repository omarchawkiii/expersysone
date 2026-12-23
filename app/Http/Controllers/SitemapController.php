<?php

namespace App\Http\Controllers;

use App\Models\HelpArticle;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $pages = Page::query()->published()->get(['slug', 'updated_at'])
            ->map(fn (Page $page): array => ['loc' => $page->slug === 'home' ? url('/') : url($page->slug), 'lastmod' => $page->updated_at]);

        $articles = HelpArticle::query()->published()->get()
            ->map(fn (HelpArticle $article): array => ['loc' => route('help.show', $article), 'lastmod' => $article->updated_at]);

        $urls = $pages->concat([
            ['loc' => route('help.index'), 'lastmod' => null],
            ['loc' => route('help.spotlight'), 'lastmod' => $articles->max('lastmod')],
        ])->concat($articles);

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
