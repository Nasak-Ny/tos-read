<?php

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\GenreSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

test('seeding the catalog repeatedly preserves default IDs and private records', function () {
    $this->seed(GenreSeeder::class);
    $this->assertDatabaseCount('users', 0);
    $this->assertDatabaseCount('books', 0);

    $defaults = Genre::query()->whereNull('user_id')->pluck('name', 'id');
    expect($defaults)->toHaveCount(29);
    expect($defaults->values()->all())->toEqualCanonicalizing([
        'Literary Fiction', 'Romance', 'Fantasy', 'Science Fiction', 'Mystery', 'Thriller',
        'Horror', 'Historical Fiction', 'Adventure', 'Young Adult',
        'Self-Help', 'Personal Development', 'Psychology', 'Philosophy', 'History',
        'Biography', 'Memoir', 'Business', 'Personal Finance', 'Science', 'Technology',
        'Health & Fitness', 'Education', 'Religion & Spirituality',
        'Poetry', 'Manga', 'Comics & Graphic Novels', 'Travel', 'Art & Design',
    ]);

    $private = Genre::factory()->create(['name' => 'My essays'])->refresh();
    $this->seed(GenreSeeder::class);
    $this->seed();

    expect(Genre::query()->whereNull('user_id')->pluck('name', 'id')->all())->toBe($defaults->all());
    expect($private->fresh()->getAttributes())->toBe($private->getAttributes());
    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('genres', 30);
});

test('the available catalog includes shared genres and only the reader’s own genres', function () {
    $shared = Genre::factory()->shared()->create();
    $first = Genre::factory()->create();
    $second = Genre::factory()->create();

    foreach ([$first, $second] as $private) {
        $reader = $private->user;

        expect($reader->availableGenres()->get()->modelKeys())->toEqualCanonicalizing([$shared->id, $private->id]);
        expect($reader->genres->sole()->is($private))->toBeTrue();
        expect($reader->can('view', $shared))->toBeTrue();
        expect($reader->can('update', $shared))->toBeFalse();
        expect($reader->can('delete', $shared))->toBeFalse();
        expect($reader->can('view', $private))->toBeTrue();
        expect($reader->can('update', $private))->toBeTrue();
        expect($reader->can('delete', $private))->toBeTrue();
    }

    expect($first->user->can('view', $second))->toBeFalse();
    expect($first->user->can('update', $second))->toBeFalse();
    expect($first->user->can('delete', $second))->toBeFalse();
    expect(Gate::allows('view', $shared))->toBeFalse();
});

test('a shared genre can be combined with private genres without exposing other readers’ books', function () {
    $book = Book::factory()->create();
    $other = Book::factory()->create();
    $shared = Genre::factory()->shared()->count(2)->create();
    $personal = Genre::factory()->for($book->user)->count(2)->create();
    $foreign = Genre::factory()->for($other->user)->create();
    $other->genres()->attach($shared->first());

    $this->actingAs($book->user);
    $book->genres()->sync([...$shared->modelKeys(), ...$personal->modelKeys()]);

    expect($book->genres)->toHaveCount(4);
    expect($shared->first()->books->sole()->is($book))->toBeTrue();
    expect($book->user->can('assign', [$shared->first(), $book]))->toBeTrue();
    expect($book->user->can('assign', [$personal->first(), $book]))->toBeTrue();
    expect($book->user->can('assign', [$shared->first(), $other]))->toBeFalse();
    expect($book->user->can('assign', [$foreign, $book]))->toBeFalse();
    expect(fn () => $book->genres()->attach($foreign))->toThrow(ValidationException::class);
    expect(fn () => $shared->last()->books()->attach($other))->toThrow(ValidationException::class);

    $shared->first()->books()->detach();
    $this->assertDatabaseHas('book_genre', ['book_id' => $other->id, 'genre_id' => $shared->first()->id]);
    $this->assertDatabaseMissing('book_genre', ['book_id' => $book->id, 'genre_id' => $shared->first()->id]);
});

test('authenticated readers cannot bypass genre visibility or write protections', function () {
    $default = Genre::factory()->shared()->create();
    $private = Genre::factory()->create();
    $reader = User::factory()->create();
    $this->actingAs($reader);

    expect(Genre::query()->find($private->id))->toBeNull();
    expect(fn () => $private->update(['name' => 'Changed']))->toThrow(AuthorizationException::class);
    expect(fn () => $private->delete())->toThrow(AuthorizationException::class);
    expect(fn () => $default->update(['name' => 'Changed']))->toThrow(AuthorizationException::class);
    expect(fn () => $default->delete())->toThrow(AuthorizationException::class);
    expect(fn () => Genre::query()->create(['name' => 'Shared']))->toThrow(AuthorizationException::class);

    $own = $reader->genres()->create(['name' => 'Personal']);
    $own->update(['name' => 'Updated']);
    expect($own->refresh()->name)->toBe('Updated');
    $own->delete();
    $this->assertModelMissing($own);
    $this->assertModelExists($default);
    $this->assertModelExists($private);
});

test('shared names are reserved on creation and rename regardless of case', function () {
    Genre::factory()->shared()->create(['name' => 'Fantasy']);
    $user = User::factory()->create();
    $private = $user->genres()->create(['name' => 'Folklore']);

    expect(fn () => $user->genres()->create(['name' => ' FANTASY ']))->toThrow(ValidationException::class);
    expect(fn () => $private->update(['name' => 'fantasy']))->toThrow(ValidationException::class);
    expect($private->refresh()->name)->toBe('Folklore');
    $private->update(['name' => 'Fables']);
    expect($private->refresh()->name)->toBe('Fables');
});

test('database uniqueness handles null owners and allows separate private collections', function () {
    $genre = Genre::factory()->create(['name' => 'Essays']);
    $other = Genre::factory()->create(['name' => 'ESSAYS']);
    Genre::factory()->shared()->create(['name' => 'History']);

    expect(fn () => DB::table('genres')->insert(['user_id' => null, 'name' => 'history']))
        ->toThrow(UniqueConstraintViolationException::class);
    expect(fn () => $genre->user->genres()->create(['name' => 'eSSays']))
        ->toThrow(UniqueConstraintViolationException::class);
    expect($other->user_id)->not->toBe($genre->user_id);
});

test('a seed conflict preserves an existing private genre and its assignments', function () {
    $book = Book::factory()->create();
    $existing = $book->user->genres()->create(['name' => 'poetry']);
    $book->genres()->attach($existing);

    expect(fn () => $this->seed(GenreSeeder::class))->toThrow(ValidationException::class);
    expect($book->refresh()->genres->sole()->is($existing))->toBeTrue();
    expect($existing->refresh()->name)->toBe('poetry');
    $this->assertDatabaseCount('genres', 1);
});

test('removing a personal genre preserves books and shared assignments', function () {
    $reader = User::factory()->create();
    $books = Book::factory()->for($reader)->count(2)->create();
    $personal = $reader->genres()->create(['name' => 'My picks']);
    $shared = Genre::factory()->shared()->create();

    foreach ($books as $book) {
        $book->genres()->attach([$personal->id, $shared->id]);
    }

    $personal->delete();

    $this->assertDatabaseMissing('book_genre', ['genre_id' => $personal->id]);
    foreach ($books as $book) {
        expect($book->refresh()->genres->sole()->is($shared))->toBeTrue();
    }

    $reader->delete();
    $this->assertModelExists($shared);
    $this->assertDatabaseCount('book_genre', 0);
});
