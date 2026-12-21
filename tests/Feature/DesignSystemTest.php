<?php

use Illuminate\Support\Facades\Blade;

test('the design system preview is unavailable in production', function () {
    app()->instance('env', 'production');

    $this->get(route('design-system'))->assertNotFound();
});

test('the local design system preview renders the approved branding and appearance controls', function () {
    app()->instance('env', 'local');

    $this->get(route('design-system'))
        ->assertOk()
        ->assertSee('Read. Reflect.')
        ->assertSee('lang="km"', false)
        ->assertSee('logo-horizontal-light.svg')
        ->assertSee('logo-horizontal-dark.svg')
        ->assertSee('logo-stacked-light.svg')
        ->assertSee('logo-stacked-dark.svg')
        ->assertSee('apple-touch-icon.png')
        ->assertSee('value="system"', false);
});

test('a field keeps its Livewire binding and accessible validation attributes', function () {
    $html = Blade::render('<x-ui.input id="contact" name="contact" type="email" label="Contact email" description="Use your email address." error="Enter a complete email address." aria-describedby="extra" wire:model.live="email" required disabled />');

    expect($html)->toContain(
        'for="contact"',
        'wire:model.live="email"',
        'type="email"',
        'required',
        'disabled',
        'aria-invalid="true"',
        'aria-describedby="extra contact-description contact-error"',
        'id="contact-error"',
    );
});
