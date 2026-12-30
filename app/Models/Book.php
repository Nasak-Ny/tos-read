<?php

namespace App\Models;

use App\Concerns\HasFixedParent;
use App\Enums\CoverColor;
use App\Enums\ReadingStatus;
use Database\Factories\BookFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $edition
 * @property string|null $author
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $cover_path
 * @property string $cover_color
 * @property ReadingStatus $status
 * @property int|null $total_pages
 * @property int|null $current_page
 * @property int|null $current_chapter_id
 * @property int|null $rating
 * @property bool $is_favorite
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Hidden(['cover_path'])]
#[Fillable([
    'title', 'edition', 'author', 'description', 'isbn', 'cover_color', 'status', 'total_pages',
    'current_page', 'current_chapter_id', 'rating', 'is_favorite', 'started_at', 'completed_at',
])]
class Book extends Model
{
    /** @use HasFactory<BookFactory> */
    use HasFactory, HasFixedParent;

    protected $attributes = [
        'status' => ReadingStatus::PlanToRead->value,
        'cover_color' => CoverColor::Forest->value,
        'is_favorite' => false,
    ];

    protected static function booted(): void
    {
        static::preventReassignmentOf('user_id');

        static::saving(function (Book $book): void {
            if ($book->isDirty('edition')) {
                $edition = Str::trim($book->edition ?? '');
                $book->edition = $edition === '' ? null : $edition;
            }

            $pageRules = ['nullable', 'integer', 'min:0'];
            if ($book->total_pages !== null) {
                $pageRules[] = 'max:'.$book->total_pages;
            }

            Validator::make($book->getAttributes(), [
                'title' => ['required', 'string', 'max:255'],
                'edition' => ['nullable', 'string', 'max:255'],
                'total_pages' => ['nullable', 'integer', 'min:1'],
                'current_page' => $pageRules,
                'rating' => ['nullable', 'integer', 'between:1,5'],
                'cover_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/D'],
                'current_chapter_id' => ['nullable', Rule::exists(BookChapter::class, 'id')->where('book_id', $book->getKey())],
            ])->validate();
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => ReadingStatus::class,
            'total_pages' => 'integer',
            'current_page' => 'integer',
            'rating' => 'integer',
            'is_favorite' => 'boolean',
            'started_at' => 'date',
            'completed_at' => 'date',
        ];
    }

    /** @return Attribute<float|null, never> */
    protected function readingProgress(): Attribute
    {
        return Attribute::get(fn (): ?float => $this->current_page === null || ! $this->total_pages
            ? null
            : round($this->current_page / $this->total_pages * 100, 2));
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsToMany<Genre, $this, BookGenre, 'pivot'> */
    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class)->using(BookGenre::class);
    }

    /** @return HasMany<BookChapter, $this> */
    public function chapters(): HasMany
    {
        return $this->hasMany(BookChapter::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return BelongsTo<BookChapter, $this> */
    public function currentChapter(): BelongsTo
    {
        return $this->belongsTo(BookChapter::class);
    }

    /** @return HasMany<ReadingUpdate, $this> */
    public function readingUpdates(): HasMany
    {
        return $this->hasMany(ReadingUpdate::class);
    }
}
