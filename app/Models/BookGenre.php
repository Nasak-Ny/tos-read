<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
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
            $owner = Book::query()->whereKey($assignment->book_id)->value('user_id');

            if ($owner === null || ! Genre::query()->whereKey($assignment->genre_id)->where('user_id', $owner)->exists()) {
                throw ValidationException::withMessages(['genre_id' => 'Choose a genre from your own library.']);
            }
        });
    }
}
