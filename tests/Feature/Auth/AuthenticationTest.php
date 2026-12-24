<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Js;
use Laravel\Fortify\Features;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertSeeText('Welcome back.')
        ->assertSee('aria-controls="field-password"', false)
        ->assertSee((string) Js::from(route('passkey.login-options')), false)
        ->assertSee((string) Js::from(route('passkey.login')), false);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('password login returns the reader to the requested personal settings page', function () {
    $user = User::factory()->create();

    $this->get(route('appearance.edit'))->assertRedirectToRoute('login');

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('appearance.edit');

    $this->assertAuthenticatedAs($user);
});

test('passkey login returns the intended URL or the personal dashboard', function (?string $destination) {
    $request = Request::create(route('passkey.login', absolute: false), 'POST', server: [
        'HTTP_ACCEPT' => 'application/json',
    ]);

    if ($destination !== null) {
        session()->put('url.intended', route($destination));
    }

    $response = app(PasskeyLoginResponse::class)->toResponse($request);

    expect($response->getData()->redirect)->toBe(route($destination ?? 'dashboard'));
})->with([null, 'appearance.edit']);

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->followingRedirects()->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertOk()
        ->assertSee('aria-describedby="field-email-error"', false)
        ->assertSee('id="field-email-error"', false)
        ->assertSeeText(__('auth.failed'))
        ->assertDontSee('wrong-password');

    $this->assertGuest();
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    if (! Features::canManageTwoFactorAuthentication()) {
        $this->markTestSkipped('Two-factor authentication is not enabled.');
    }

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});
