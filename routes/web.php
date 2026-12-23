<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'show'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::post('/contact-us', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/help-center', [HelpController::class, 'index'])->name('help.index');
Route::get('/help-center/spotlight-tms', [HelpController::class, 'spotlight'])->name('help.spotlight');
Route::get('/help-center/spotlight-tms/{article}', [HelpController::class, 'show'])->name('help.show');

// Addresses used by the former WordPress site.
foreach (config('seo.redirects') as $from => $to) {
    Route::permanentRedirect($from, $to);
}

Route::get('/help-center/{slug}', fn (string $slug) => redirect()->route('help.show', $slug, 301))->where('slug', 'tms-[a-z-]+');

Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '(?!admin$)[a-z0-9-]+')->name('page');
