<?php

use App\Models\User;
use Laravel\Fortify\Features;
use PragmaRX\Google2FA\Google2FA;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());
});

test('two factor challenge redirects to login when not authenticated', function () {
    $response = $this->get(route('two-factor.login'));

    $response->assertRedirect(route('login'));
});

test('two factor challenge can be rendered', function () {
    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('two-factor.login'));

    $this->get(route('two-factor.login'))
        ->assertOk()
        ->assertSeeText('Authentication code')
        ->assertSeeText('Use a recovery code')
        ->assertSee('autocomplete="one-time-code"', false);
});

test('the two factor screen retains recovery mode after an invalid recovery code', function () {
    $user = User::factory()->withTwoFactor()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('two-factor.login');

    $this->followingRedirects()
        ->post(route('two-factor.login.store'), ['recovery_code' => 'incorrect'])
        ->assertOk()
        ->assertSee('aria-describedby="field-recovery-code-description field-recovery-code-error"', false)
        ->assertSeeText('The provided two factor recovery code was invalid.');

    $this->followRedirects = false;
    $this->post(route('two-factor.login.store'), ['recovery_code' => 'recovery-code-1'])
        ->assertRedirectToRoute('dashboard', ['current_team' => $user->personalTeam()->slug]);

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->recoveryCodes())->not->toContain('recovery-code-1');
});

test('an authenticator code completes two factor login', function () {
    $authenticator = new Google2FA;
    $secret = $authenticator->generateSecretKey();
    $user = User::factory()->withTwoFactor()->create(['two_factor_secret' => encrypt($secret)]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('two-factor.login');

    $this->post(route('two-factor.login.store'), ['code' => $authenticator->getCurrentOtp($secret)])
        ->assertRedirectToRoute('dashboard', ['current_team' => $user->personalTeam()->slug]);

    $this->assertAuthenticatedAs($user);
});
