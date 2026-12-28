<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * @property int $book_id
 * @property int $genre_id
 */
class BookGenre extends Pivot
{
    public $timestamps = false;

    protected static function booted(): void
    {
        static::saving(function (BookGenre $assignment): void {
            $book = Book::query()->findOrFail($assignment->book_id);
            $genre = Genre::query()->availableTo($book->user_id)->find($assignment->genre_id);

            if ($genre === null || (auth()->check() && Gate::denies('assign', [$genre, $book]))) {
                throw ValidationException::withMessages(['genre_id' => 'Choose an available genre for your own book.']);
            }
        });
    }
}
