<?php

namespace App\Http\Controllers;

use App\Models\HelpArticle;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = Page::query()->published()->pluck('slug')
            ->map(fn (string $slug): string => $slug === 'home' ? url('/') : url($slug))
            ->push(route('help.index'), route('help.spotlight'))
            ->merge(HelpArticle::query()->published()->get()->map(fn (HelpArticle $article): string => route('help.show', $article)));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
