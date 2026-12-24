<?php

use App\Models\User;

test('guests see the landing page sections and can reach registration and sign in', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeTextInOrder([
            'Read more.',
            'Remember more.',
            'Your library, your way.',
            'Keep what matters.',
            'Every new word is a discovery.',
            'Make every page count.',
        ])
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="#features"', false)
        ->assertSee('href="#how-it-works"', false)
        ->assertSee('lang="km">ការចង់ដឹងចង់ឃើញ', false)
        ->assertSee('Translation preview');
});

test('signed-in readers can open the dashboard for their current team from the landing page', function () {
    $user = User::factory()->create();
    $dashboard = route('dashboard', ['current_team' => $user->currentTeam->slug]);

    $this->actingAs($user)->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.$dashboard.'"', false)
        ->assertSee('Open dashboard')
        ->assertDontSee('href="'.route('register').'"', false);
});
