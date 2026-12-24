<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk()
        ->assertSeeText('Start your journal.')
        ->assertSee('aria-controls="field-password"', false)
        ->assertSee('aria-controls="field-password-confirmation"', false);
});

test('new users can register without creating a team', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::where('email', 'test@example.com')->firstOrFail();

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
    expect($user->hasVerifiedEmail())->toBeFalse()
        ->and(Schema::hasTable('teams'))->toBeFalse()
        ->and(Schema::hasColumn('users', 'current_team_id'))->toBeFalse();
});
