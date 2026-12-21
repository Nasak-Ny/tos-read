<?php

use Illuminate\Support\Facades\DB;

test('feature tests use only an in-memory SQLite connection', function () {
    expect(DB::connection()->getDriverName())->toBe('sqlite')
        ->and(DB::selectOne("select file from pragma_database_list where name = 'main'")->file)->toBe('')
        ->and(array_keys(config('database.connections')))->toBe(['sqlite']);
});

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
});
