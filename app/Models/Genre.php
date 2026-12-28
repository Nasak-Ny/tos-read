<?php

namespace App\Models;

use App\Concerns\HasFixedParent;
use Database\Factories\GenreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Hidden(['default_name'])]
#[Fillable(['name'])]
class Genre extends Model
{
    /** @use HasFactory<GenreFactory> */
    use HasFactory, HasFixedParent;

    protected static function booted(): void
    {
        static::preventReassignmentOf('user_id');

        static::addGlobalScope('reader', function (Builder $query): void {
            $reader = auth()->user();
            if ($reader instanceof User) {
                $query->availableTo($reader);
            }
        });

        static::deleting(function (Genre $genre): void {
            if (auth()->check()) {
                Gate::authorize('delete', $genre);
            }
        });

        static::saving(function (Genre $genre): void {
            if (auth()->check()) {
                Gate::authorize($genre->exists ? 'update' : 'create', $genre);
            }

            if (! array_key_exists('user_id', $genre->getAttributes())) {
                throw ValidationException::withMessages(['user_id' => 'Create a genre through its owner.']);
            }

            $genre->name = trim($genre->name);
            if (! $genre->isDirty('name')) {
                return;
            }

            $conflicts = static::query()->where('name', $genre->name);

            // A shared name is reserved across all libraries. Private names can repeat between readers.
            if ($genre->isDefault()) {
                $conflicts->whereNotNull('user_id');
            } else {
                $conflicts->whereNull('user_id');
            }

            if ($conflicts->exists()) {
                throw ValidationException::withMessages(['name' => 'This genre name is already in use.']);
            }
        });
    }

    public function isDefault(): bool
    {
        return $this->user_id === null;
    }

    /** @param Builder<Genre> $query */
    #[Scope]
    protected function availableTo(Builder $query, User|int $reader): void
    {
        $ownerId = $reader instanceof User ? $reader->id : $reader;

        $query->where(function (Builder $genres) use ($ownerId): void {
            $genres->whereNull('genres.user_id')->orWhere('genres.user_id', $ownerId);
        });
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsToMany<Book, $this, BookGenre, 'pivot'> */
    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class)
            ->using(BookGenre::class)
            ->wherePivotIn('book_id', Book::query()->select('id')->where('user_id', auth()->id() ?? $this->user_id));
    }
}
