<?php

use App\Enums\CoverColor;
use App\Enums\ReadingStatus;
use App\Models\Book;
use App\Models\BookChapter;
use App\Models\Genre;
use App\Models\ReadingUpdate;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;

test('a title alone starts a personal book with optional metadata', function () {
    $user = User::factory()->create();
    $book = $user->books()->create(['title' => 'តោះអាន 📚']);
    $book->refresh();

    expect($book->user->is($user))->toBeTrue();
    expect($book->title)->toBe('តោះអាន 📚');
    expect($book->status)->toBe(ReadingStatus::PlanToRead);
    expect($book->is_favorite)->toBeFalse();
    expect($book->cover_color)->toBe(CoverColor::Forest->value);
    expect($book->only(['author', 'description', 'isbn', 'cover_path', 'current_chapter_id', 'rating', 'started_at', 'completed_at']))
        ->each->toBeNull();
    expect($book->reading_progress)->toBeNull();
});

test('owners can keep multiple copies of an ISBN and stable custom covers', function () {
    $user = User::factory()->create();
    $copy = ['isbn' => '9781234567890', 'cover_color' => '#AABBCC'];
    $book = Book::factory()->for($user)->create($copy);
    Book::factory()->for($user)->create($copy);

    $book->cover_path = 'private/cover.webp';
    $book->save();
    expect($book->refresh()->toArray())->not->toHaveKey('cover_path');
    expect($book->refresh()->cover_color)->toBe('#AABBCC');

    $book->cover_path = null;
    $book->save();
    expect($book->refresh()->cover_color)->toBe('#AABBCC');
    expect($user->books)->toHaveCount(2);
});

test('each reading status round trips through books and their history', function (ReadingStatus $status, string $label) {
    $book = Book::factory()->create(['status' => $status, 'started_at' => '2026-01-10', 'is_favorite' => true]);
    $snapshot = ReadingUpdate::factory()->for($book)->create(['status' => $status]);

    expect($book->refresh()->status)->toBe($status);
    expect($book->started_at->toDateString())->toBe('2026-01-10');
    expect($book->is_favorite)->toBeTrue();
    expect($snapshot->refresh()->status)->toBe($status);
    expect($snapshot->recorded_at)->toBeInstanceOf(DateTimeInterface::class);
    expect($status->label())->toBe($label);
})->with([
    [ReadingStatus::Reading, 'Reading'],
    [ReadingStatus::PlanToRead, 'Plan to Read'],
    [ReadingStatus::Completed, 'Completed'],
    [ReadingStatus::Paused, 'Paused'],
    [ReadingStatus::Dropped, 'Dropped'],
]);

test('reading percentage distinguishes an unknown page from page zero', function (?int $current, ?int $total, ?float $percentage) {
    $book = Book::factory()->create(['current_page' => $current, 'total_pages' => $total]);

    expect($book->refresh()->reading_progress)->toBe($percentage);
})->with([
    [null, 300, null],
    [75, null, null],
    [0, 300, 0.0],
    [1, 3, 33.33],
    [300, 300, 100.0],
]);

test('invalid book attributes are rejected before persistence', function (array $attributes) {
    expect(fn () => Book::factory()->create($attributes))->toThrow(ValidationException::class);
    $this->assertDatabaseCount('books', 0);
})->with([
    [['title' => ' ']],
    [['rating' => 0]],
    [['rating' => 6]],
    [['rating' => 2.5]],
    [['total_pages' => 0]],
    [['total_pages' => -1]],
    [['current_page' => -1]],
    [['current_page' => 101, 'total_pages' => 100]],
    [['cover_color' => '#ZZZZZZ']],
]);

test('a reader can organize a book into multiple personal genres', function () {
    $book = Book::factory()->create();
    $genres = Genre::factory()->for($book->user)->count(2)->create();
    $book->genres()->sync($genres);

    expect($book->genres->modelKeys())->toEqualCanonicalizing($genres->modelKeys());
    expect($book->user->genres)->toHaveCount(2);
    expect($genres->first()->user->is($book->user))->toBeTrue();
    expect($genres->first()->books->sole()->is($book))->toBeTrue();
    expect(fn () => $book->genres()->attach($genres->first()))->toThrow(UniqueConstraintViolationException::class);
});

test('genre names are unique per reader', function () {
    $genre = Genre::factory()->create(['name' => 'Biography']);
    Genre::factory()->create(['name' => 'Biography']);

    expect(fn () => $genre->user->genres()->create(['name' => 'Biography']))->toThrow(UniqueConstraintViolationException::class);
});

test('genre assignments check ownership from both directions', function () {
    $book = Book::factory()->create();
    $genre = Genre::factory()->create();

    expect(fn () => $book->genres()->attach($genre))->toThrow(ValidationException::class);
    expect(fn () => $genre->books()->sync([$book->id]))->toThrow(ValidationException::class);
    $this->assertDatabaseCount('book_genre', 0);
});

test('current and historical chapters must belong to the same book even for one reader', function () {
    $book = Book::factory()->create();
    $other = Book::factory()->for($book->user)->create();
    $chapter = BookChapter::factory()->for($other)->create();

    expect(fn () => $book->update(['current_chapter_id' => $chapter->id]))->toThrow(ValidationException::class);
    expect(fn () => ReadingUpdate::factory()->for($book)->create(['book_chapter_id' => $chapter->id]))
        ->toThrow(ValidationException::class);
    expect($book->refresh()->currentChapter)->toBeNull();
    $this->assertDatabaseCount('reading_updates', 0);
});

test('a different reader cannot supply a chapter for an existing book or history entry', function () {
    $book = Book::factory()->create();
    $foreignChapter = BookChapter::factory()->create();
    $update = ReadingUpdate::factory()->for($book)->create();

    expect(fn () => $book->currentChapter()->associate($foreignChapter)->save())->toThrow(ValidationException::class);
    expect(fn () => $update->bookChapter()->associate($foreignChapter)->save())->toThrow(ValidationException::class);
    expect($book->refresh()->current_chapter_id)->toBeNull();
    expect($update->refresh()->book_chapter_id)->toBeNull();
});

test('a snapshot cannot record an invalid page', function (int $page) {
    $book = Book::factory()->create(['total_pages' => 150]);

    expect(fn () => ReadingUpdate::factory()->for($book)->create(['current_page' => $page]))
        ->toThrow(ValidationException::class);
})->with([-1, 151]);

test('a chapter can be deleted without erasing its reading history', function () {
    $book = Book::factory()->create();
    $chapter = BookChapter::factory()->for($book)->create(['sort_order' => 2]);
    $first = BookChapter::factory()->for($book)->create(['sort_order' => 1]);
    $book->currentChapter()->associate($chapter)->save();
    $update = ReadingUpdate::factory()->for($book)->for($chapter)->create(['current_page' => 42]);

    expect($book->chapters->modelKeys())->toBe([$first->id, $chapter->id]);
    expect($book->refresh()->currentChapter->is($chapter))->toBeTrue();
    expect($chapter->readingUpdates->sole()->is($update))->toBeTrue();
    expect($update->bookChapter->is($chapter))->toBeTrue();
    $chapter->delete();

    expect($book->refresh()->currentChapter)->toBeNull();
    expect($update->refresh()->bookChapter)->toBeNull();
    expect($book->readingUpdates->sole()->current_page)->toBe(42);
});

test('deleting a genre preserves books and deleting a book preserves genres', function () {
    $book = Book::factory()->create();
    $genres = Genre::factory()->for($book->user)->count(2)->create();
    $book->genres()->attach($genres);
    $genres->first()->delete();
    expect($book->refresh()->genres)->toHaveCount(1);

    $chapter = BookChapter::factory()->for($book)->create();
    $book->currentChapter()->associate($chapter)->save();
    ReadingUpdate::factory()->for($book)->for($chapter)->create();
    $book->delete();

    $this->assertDatabaseCount('book_genre', 0);
    $this->assertDatabaseCount('book_chapters', 0);
    $this->assertDatabaseCount('reading_updates', 0);
    $this->assertModelExists($genres->last());
});

test('user deletion removes only their library', function () {
    $book = Book::factory()->create();
    $other = Book::factory()->create();
    $genre = Genre::factory()->for($book->user)->create();
    $book->genres()->attach($genre);
    $chapter = BookChapter::factory()->for($book)->create();
    $book->currentChapter()->associate($chapter)->save();
    $update = ReadingUpdate::factory()->for($book)->for($chapter)->create();

    $book->user->delete();

    $this->assertModelMissing($genre);
    $this->assertModelMissing($book);
    $this->assertModelMissing($chapter);
    $this->assertModelMissing($update);
    $this->assertModelExists($other);
    $this->assertDatabaseCount('book_genre', 0);
});
