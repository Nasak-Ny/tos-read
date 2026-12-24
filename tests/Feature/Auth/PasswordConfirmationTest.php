<?php

use App\Models\User;
use Illuminate\Support\Js;

test('confirm password screen can be rendered', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('password.confirm'));

    $response->assertOk()
        ->assertSee(route('password.confirm.store'))
        ->assertSee((string) Js::from(route('passkey.confirm-options')), false);
});

test('password confirmation returns the user to security settings', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('security.edit'))
        ->assertRedirectToRoute('password.confirm');

    $this->post(route('password.confirm.store'), ['password' => 'password'])
        ->assertRedirectToRoute('security.edit')
        ->assertSessionHas('auth.password_confirmed_at');
});
