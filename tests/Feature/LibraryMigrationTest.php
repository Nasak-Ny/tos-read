<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

test('the library installs, rolls back and reinstalls independently of existing accounts', function () {
    config(['database.connections.library' => config('database.connections.sqlite')]);
    $database = DB::connection('library');
    $schema = Schema::connection('library');
    $options = ['--database' => 'library'];
    $tables = ['books', 'genres', 'book_genre', 'book_chapters', 'reading_updates'];

    expect(Artisan::call('migrate', $options))->toBe(0);
    expect(Artisan::call('migrate:rollback', [...$options, '--step' => 2]))->toBe(0);

    $userId = $database->table('users')->insertGetId(['name' => 'Reader', 'email' => 'reader@example.test', 'password' => 'test']);
    $bookId = $database->table('books')->insertGetId(['user_id' => $userId, 'title' => 'តោះអាន 📚']);
    $chapterId = $database->table('book_chapters')->insertGetId(['book_id' => $bookId, 'title' => 'Opening', 'sort_order' => 1]);
    $database->table('books')->where('id', $bookId)->update(['current_chapter_id' => $chapterId]);

    $genreId = $database->table('genres')->insertGetId(['user_id' => $userId, 'name' => 'Personal']);
    $database->table('book_genre')->insert(['book_id' => $bookId, 'genre_id' => $genreId]);

    expect(Artisan::call('migrate', $options))->toBe(0);
    expect($database->table('books')->where('id', $bookId)->first(['title', 'edition']))
        ->toMatchObject(['title' => 'តោះអាន 📚', 'edition' => null]);
    expect($database->table('genres')->where('user_id', $userId)->value('name'))->toBe('Personal');
    expect($database->table('book_genre')->where('book_id', $bookId)->value('genre_id'))->toBe($genreId);
    expect($database->select('PRAGMA foreign_key_check'))->toBeEmpty();

    expect(Artisan::call('migrate:rollback', [...$options, '--step' => 7]))->toBe(0);
    expect($schema->getTableListing(schemaQualified: false))->not->toContain(...$tables);
    expect($database->table('users')->where('id', $userId)->exists())->toBeTrue();

    expect(Artisan::call('migrate', $options))->toBe(0);
    expect($schema->getTableListing(schemaQualified: false))->toContain(...$tables);
    expect($database->select('PRAGMA foreign_key_check'))->toBeEmpty();
});
