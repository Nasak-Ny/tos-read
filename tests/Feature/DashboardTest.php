<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get('/dashboard')->assertRedirectToRoute('login');
});

test('verified readers can visit the personal dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false)
        ->assertDontSee('create-team-modal')
        ->assertDontSee('team-switcher')
        ->assertDontSee('pending-invitations-modal')
        ->assertDontSee('https://github.com/laravel/livewire-starter-kit')
        ->assertDontSee('https://laravel.com/docs/starter-kits');
});

test('the dashboard still requires a verified email address', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get('/dashboard')
        ->assertRedirectToRoute('verification.notice');
});

test('retired team routes are unavailable', function (string $path) {
    $this->actingAs(User::factory()->create())
        ->get($path)
        ->assertNotFound();
})->with(['/old-team/dashboard', '/settings/teams', '/settings/teams/old-team']);
