<?php

use App\Models\User;
use Illuminate\Support\Facades\Blade;

test('guests see the landing page sections and can reach registration and sign in', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeTextInOrder([
            'Read more.',
            'Remember more.',
            'Your library, your way.',
            'Keep what matters.',
            'Every new word is a discovery.',
            'Capture new words, understand their meanings, and make them part of your everyday vocabulary.',
            'Vocabulary notebook',
            'Curiosity',
            'A desire to learn or know more.',
            'Curiosity made me turn the page.',
            'Khmer translation',
            'Make every page count.',
        ])
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('href="#features"', false)
        ->assertSee('href="#how-it-works"', false)
        ->assertSee('lang="km" dir="auto">ការចង់ដឹងចង់ឃើញ', false)
        ->assertSee('Keep asking <span lang="km">ហេតុអ្វី</span> as I read.', false);
});

test('the vocabulary notebook can show an entry without a translation', function () {
    $preview = Blade::render('<x-landing.vocabulary-preview />');

    expect($preview)
        ->toContain('Curiosity', 'noun', 'A desire to learn or know more.', 'Curiosity made me turn the page.')
        ->not->toContain('Khmer translation');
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
