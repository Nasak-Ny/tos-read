<?php

use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/design-system', function (): View {
    abort_unless(app()->isLocal(), 404);

    return view('design-system');
})->name('design-system');

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')->name('dashboard');
    });

require __DIR__.'/settings.php';
