<?php

namespace App\Models;

use App\Concerns\HasFixedParent;
use Database\Factories\BookChapterFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $book_id
 * @property string $title
 * @property int $sort_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['title', 'sort_order'])]
class BookChapter extends Model
{
    /** @use HasFactory<BookChapterFactory> */
    use HasFactory, HasFixedParent;

    protected static function booted(): void
    {
        static::preventReassignmentOf('book_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    /** @return BelongsTo<Book, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** @return HasMany<ReadingUpdate, $this> */
    public function readingUpdates(): HasMany
    {
        return $this->hasMany(ReadingUpdate::class);
    }
}
