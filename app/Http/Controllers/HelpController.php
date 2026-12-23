<?php

namespace App\Http\Controllers;

use App\Models\HelpArticle;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function index(): View
    {
        return view('help.index');
    }

    public function spotlight(): View
    {
        return view('help.spotlight', ['articles' => HelpArticle::query()->published()->get()]);
    }

    public function show(HelpArticle $article): View
    {
        abort_unless($article->is_published, 404);

        return view('help.article', [
            'article' => $article,
            'articles' => HelpArticle::query()->published()->get(['slug', 'title']),
        ]);
    }
}
