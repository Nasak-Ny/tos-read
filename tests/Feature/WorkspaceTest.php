<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('the overview welcomes the signed-in reader with an empty library', function () {
    $reader = User::factory()->create(['name' => 'Lina Chan']);

    $this->actingAs($reader)->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Welcome back, Lina.')
        ->assertSeeText('Your library starts here.')
        ->assertSeeText('Add your first book to begin tracking your reading.')
        ->assertSeeText('No notes yet.')
        ->assertSeeText('No words saved yet.')
        ->assertSee('images/landing/book-stack.webp')
        ->assertSee(route('logout'))
        ->assertDontSee('images/landing/books/')
        ->assertDontSee('href="'.url('/library').'"', false)
        ->assertDontSee('href="'.url('/notes').'"', false)
        ->assertDontSee('href="'.url('/vocabulary').'"', false)
        ->assertDontSee('href="'.url('/review').'"', false)
        ->assertDontSee('href="'.url('/statistics').'"', false);
});

test('profile changes update the account menu and report success', function () {
    $reader = User::factory()->create(['email' => 'reader@example.test']);

    Livewire::actingAs($reader)
        ->test('pages::settings.profile')
        ->set('name', 'Lin Chan')
        ->call('updateProfileInformation')
        ->assertHasNoErrors()
        ->assertDispatched('profile-updated', name: 'Lin Chan', email: 'reader@example.test', initials: 'LC')
        ->assertDispatched('notify', message: 'Profile updated.');

    expect($reader->refresh()->name)->toBe('Lin Chan');
});

test('a reader can request a new verification email from profile settings', function () {
    Notification::fake();
    $reader = User::factory()->unverified()->create();

    Livewire::actingAs($reader)
        ->test('pages::settings.profile')
        ->assertSeeText('Your email address is unverified.')
        ->call('resendVerificationNotification')
        ->assertSeeText('A new verification link has been sent to your email address.');

    Notification::assertSentTo($reader, VerifyEmail::class);
    expect($reader->refresh()->email_verified_at)->toBeNull();
});
