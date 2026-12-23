<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(string $slug = 'home'): View
    {
        $page = Page::query()->published()->where('slug', $slug)->firstOrFail();

        return view('page', ['page' => $page]);
    }
}
