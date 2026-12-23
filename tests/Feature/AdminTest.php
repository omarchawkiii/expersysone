<?php

use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\HelpArticles\Pages\EditHelpArticle;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Models\HelpArticle;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->seed(SiteContentSeeder::class);
});

/** Every filled value of a page's blocks, so empty fields added by the form do not count. */
function filledValues(Page $page): array
{
    return collect(Arr::dot($page->blocks))->filter(fn ($value) => filled($value) && $value !== false)
        ->map(fn ($value) => (string) $value)->sortKeys()->all();
}

it('protects the back office', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('loads the admin screens', function () {
    $this->actingAs(User::factory()->create());

    foreach (['/admin', '/admin/pages', '/admin/help-articles', '/admin/contact-messages', '/admin/site-settings'] as $path) {
        $this->get($path)->assertOk();
    }
});

it('saves every page without losing content', function () {
    $this->actingAs(User::factory()->create());

    foreach (Page::all() as $page) {
        $before = filledValues($page);

        Livewire::test(EditPage::class, ['record' => $page->getKey()])->call('save')->assertHasNoFormErrors();

        expect(filledValues($page->fresh()))->toEqual($before, $page->slug);
    }
});

it('saves every help article without losing structure', function () {
    $this->actingAs(User::factory()->create());

    foreach (HelpArticle::all() as $article) {
        $count = fn (string $html) => collect(['<h2', '<h3', '<table', '<tr', '<li', '<img'])
            ->mapWithKeys(fn ($tag) => [$tag => substr_count($html, $tag)])->all();
        $before = $count($article->body);

        Livewire::test(EditHelpArticle::class, ['record' => $article->getRouteKey()])->call('save')->assertHasNoFormErrors();

        expect($count($article->fresh()->body))->toEqual($before, $article->slug);
    }
});

it('saves the contact details', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(SiteSettings::class)->set('data.phone', '+60 1 234')->call('save')->assertHasNoFormErrors();

    expect(Setting::find('phone')->value)->toBe('+60 1 234')
        ->and(Setting::find('logo')->value)->toBe('media/logo.png');
});
