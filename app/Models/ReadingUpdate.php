<?php

namespace App\Models;

use App\Concerns\HasFixedParent;
use App\Enums\ReadingStatus;
use Database\Factories\ReadingUpdateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * @property int $id
 * @property int $book_id
 * @property int|null $book_chapter_id
 * @property int|null $current_page
 * @property ReadingStatus $status
 * @property Carbon $recorded_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['book_chapter_id', 'current_page', 'status', 'recorded_at'])]
class ReadingUpdate extends Model
{
    /** @use HasFactory<ReadingUpdateFactory> */
    use HasFactory, HasFixedParent;

    protected static function booted(): void
    {
        static::preventReassignmentOf('book_id');

        static::saving(function (ReadingUpdate $update): void {
            $pageRules = ['nullable', 'integer', 'min:0'];
            if ($update->current_page !== null) {
                $total = $update->book()->value('total_pages');
                if ($total !== null) {
                    $pageRules[] = 'max:'.$total;
                }
            }

            Validator::make($update->getAttributes(), [
                'current_page' => $pageRules,
                'book_chapter_id' => ['nullable', Rule::exists(BookChapter::class, 'id')->where('book_id', $update->book_id)],
            ])->validate();
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => ReadingStatus::class,
            'current_page' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Book, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** @return BelongsTo<BookChapter, $this> */
    public function bookChapter(): BelongsTo
    {
        return $this->belongsTo(BookChapter::class);
    }
}
