<?php

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/design-system', function (): View {
    abort_unless(app()->isLocal(), 404);

    return view('design-system');
})->name('design-system');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
