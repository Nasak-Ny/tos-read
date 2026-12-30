<?php

use App\Http\Controllers\LibraryCoverController;
use App\Models\Book;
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

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::livewire('/library', 'pages::library')->can('viewAny', Book::class)->name('library');
    Route::livewire('/library/create', 'pages::book-form')->can('create', Book::class)->name('library.create');
    Route::livewire('/library/{book}/edit', 'pages::book-form')->whereNumber('book')->can('update', 'book')->name('library.edit');
    Route::get('/library/{book}/cover', LibraryCoverController::class)->whereNumber('book')->name('library.cover');
});

require __DIR__.'/settings.php';
