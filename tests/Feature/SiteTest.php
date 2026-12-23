<?php

use App\Mail\ContactRequest;
use App\Models\ContactMessage;
use App\Models\HelpArticle;
use App\Models\Page;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
    $this->seed(SiteContentSeeder::class);
});

it('serves every public page', function () {
    $paths = Page::pluck('slug')->map(fn ($slug) => $slug === 'home' ? '/' : "/{$slug}")
        ->push('/help-center', '/help-center/spotlight-tms', '/sitemap.xml')
        ->merge(HelpArticle::pluck('slug')->map(fn ($slug) => "/help-center/spotlight-tms/{$slug}"));

    expect($paths)->toHaveCount(20);

    $paths->each(fn ($path) => $this->get($path)->assertOk());
});

it('only references media that exists', function () {
    $content = Page::all()->toJson(JSON_UNESCAPED_SLASHES).HelpArticle::pluck('body')->implode('');

    preg_match_all('#media/[^"\\\\?<>]+\.(?:png|jpe?g|webp|mp4)#', $content, $matches);

    expect($matches[0])->not->toBeEmpty()
        ->and(collect($matches[0])->unique()->reject(fn ($path) => Storage::disk('public')->exists($path))->values()->all())->toBe([]);
});

it('redirects the old addresses', function () {
    $this->get('/contact')->assertRedirect('/contact-us');
    $this->get('/help-center/tms-dashboard')->assertRedirect('/help-center/spotlight-tms/tms-dashboard');
});

it('hides unpublished and unknown pages', function () {
    Page::where('slug', 'pricing')->update(['is_published' => false]);

    $this->get('/pricing')->assertNotFound();
    $this->get('/nope')->assertNotFound();
});

it('stores a contact request', function () {
    $this->from('/contact-us')->post('/contact-us', [
        'type' => 'Sales Inquiry', 'name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Hello',
    ])->assertRedirect('/contact-us#contact-form')->assertSessionHas('contact_sent');

    expect(ContactMessage::sole()->name)->toBe('Jane');
});

it('emails each request type to its mailbox', function (string $type, string $mailbox) {
    Mail::fake();

    $this->post('/contact-us', ['type' => $type, 'name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Hello']);

    Mail::assertSent(ContactRequest::class, fn (ContactRequest $mail) => $mail->hasTo($mailbox) && $mail->hasReplyTo('jane@example.com'));
    expect(ContactMessage::sole()->sent_to)->toBe($mailbox);
})->with([
    ['Sales Inquiry', 'sales@expersysone.com'],
    ['Support Inquiry', 'support@expersysone.com'],
    ['Others', 'support@expersysone.com'],
]);

it('keeps the request when the mail server fails', function () {
    Mail::shouldReceive('to->send')->andThrow(new RuntimeException('SMTP down'));

    $this->post('/contact-us', ['type' => 'Others', 'name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Hello'])
        ->assertSessionHas('contact_sent');

    expect(ContactMessage::sole()->sent_at)->toBeNull();
});

it('rejects invalid and spam requests', function () {
    $this->from('/contact-us')->post('/contact-us', ['website' => 'spam.example'])
        ->assertSessionHasErrors(['type', 'name', 'email', 'message', 'website'], null, 'contact');

    expect(ContactMessage::count())->toBe(0);
});

it('does not overwrite edited content when seeded again', function () {
    Page::where('slug', 'home')->update(['title' => 'Changed']);

    $this->seed(SiteContentSeeder::class);

    expect(Page::where('slug', 'home')->value('title'))->toBe('Changed');
});
