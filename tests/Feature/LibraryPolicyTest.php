<?php

use App\Models\Book;
use App\Models\BookChapter;
use App\Models\Genre;
use App\Models\ReadingUpdate;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

test('personal library policies authorize only the owner', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $book = Book::factory()->for($owner)->create();
    $genre = Genre::factory()->for($owner)->create();
    $chapter = BookChapter::factory()->for($book)->create();
    $update = ReadingUpdate::factory()->for($book)->create();

    foreach ([$book, $genre, $chapter, $update] as $record) {
        foreach (['view', 'update', 'delete'] as $ability) {
            expect($owner->can($ability, $record))->toBeTrue();
            expect($stranger->can($ability, $record))->toBeFalse();
            expect(Gate::allows($ability, $record))->toBeFalse();
        }
    }

    foreach (['create', 'viewAny'] as $ability) {
        foreach ([Book::class, Genre::class] as $resource) {
            expect($owner->can($ability, $resource))->toBeTrue();
            expect(Gate::allows($ability, $resource))->toBeFalse();
        }

        foreach ([BookChapter::class, ReadingUpdate::class] as $resource) {
            expect($owner->can($ability, [$resource, $book]))->toBeTrue();
            expect($stranger->can($ability, [$resource, $book]))->toBeFalse();
        }
    }

    expect($stranger->books)->toBeEmpty();
    expect($stranger->genres)->toBeEmpty();
});

test('changing ownership cannot invalidate existing associations', function () {
    $book = Book::factory()->create();
    $other = Book::factory()->create();
    $genre = Genre::factory()->for($book->user)->create();
    $book->genres()->attach($genre);
    $chapter = BookChapter::factory()->for($book)->create();
    $update = ReadingUpdate::factory()->for($book)->for($chapter)->create();

    foreach ([$book, $genre] as $record) {
        expect(fn () => $record->user()->associate($other->user)->save())->toThrow(ValidationException::class);
    }

    foreach ([$chapter, $update] as $record) {
        expect(fn () => $record->book()->associate($other)->save())->toThrow(ValidationException::class);
    }

    expect($other->refresh()->genres)->toBeEmpty();
    expect($other->chapters)->toBeEmpty();
    expect($other->readingUpdates)->toBeEmpty();
});
