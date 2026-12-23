<?php

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->me = User::factory()->create();
    $this->actingAs($this->me);
});

it('shows the administrators page', function () {
    $this->get('/admin/users')->assertOk()->assertSee($this->me->email);
});

it('adds an administrator with a hashed password', function () {
    Livewire::test(ManageUsers::class)
        ->callAction('create', ['name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'secret-pass', 'password_confirmation' => 'secret-pass'])
        ->assertHasNoFormErrors();

    expect(Hash::check('secret-pass', User::firstWhere('email', 'jane@example.com')->password))->toBeTrue();
});

it('refuses a short, unconfirmed or duplicate account', function () {
    Livewire::test(ManageUsers::class)
        ->callAction('create', ['name' => 'X', 'email' => $this->me->email, 'password' => 'short', 'password_confirmation' => 'other'])
        ->assertHasFormErrors(['email', 'password']);

    expect(User::count())->toBe(1);
});

it('edits an administrator and keeps the password when left empty', function () {
    $other = User::factory()->create();

    Livewire::test(ManageUsers::class)
        ->callAction(TestAction::make('edit')->table($other), ['name' => 'Renamed'])
        ->assertHasNoFormErrors();

    expect($other->fresh())->name->toBe('Renamed')->password->toBe($other->password);
});

it('deletes another administrator but never yourself', function () {
    $other = User::factory()->create();

    Livewire::test(ManageUsers::class)
        ->assertActionHidden(TestAction::make('delete')->table($this->me))
        ->callAction(TestAction::make('delete')->table($other));

    expect(User::pluck('id')->all())->toBe([$this->me->id]);
});
