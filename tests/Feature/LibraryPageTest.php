<?php

use App\Enums\ReadingStatus;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('only verified readers can open the library', function () {
    $this->get('/library')->assertRedirectToRoute('login');

    $this->actingAs(User::factory()->unverified()->create())->get('/library')
        ->assertRedirectToRoute('verification.notice');

    $this->actingAs(User::factory()->create())->get('/library')
        ->assertOk()
        ->assertSeeLivewire('pages::library')
        ->assertSeeText('My Library')
        ->assertSeeText('Your bookshelf is empty')
        ->assertDontSeeText('No matching books')
        ->assertSee(route('library.create'))
        ->assertSee('images/landing/book-stack.webp');
});

test('another reader’s books never populate an empty library or its search results', function () {
    $reader = User::factory()->create();
    $other = Book::factory()->create(['title' => 'Invisible title', 'author' => 'Private Writer', 'isbn' => '1234509876']);
    Genre::factory()->for($other->user)->create(['name' => 'Hidden category']);

    Livewire::actingAs($reader)->test('pages::library')
        ->assertSee('Your bookshelf is empty')
        ->assertDontSee('Invisible title')
        ->assertDontSee('Hidden category')
        ->set('search', 'Private Writer')
        ->assertSee('Your bookshelf is empty')
        ->assertDontSee('Invisible title')
        ->set('search', '1234509876')
        ->assertDontSee('Invisible title');
});

test('search matches partial titles, authors and formatted ISBNs', function (string $term) {
    $reader = User::factory()->create();
    Book::factory()->for($reader)->create(['title' => 'Quiet Rivers', 'author' => 'Anna Kim', 'isbn' => '978-1-234-56789-7']);
    Book::factory()->for($reader)->create(['title' => 'A noisy city']);

    Livewire::actingAs($reader)->test('pages::library')
        ->set('search', $term)
        ->assertSeeText('Quiet Rivers')
        ->assertDontSeeText('A noisy city');
})->with(['quiet', 'anna', '9781234567897', '234-567']);

test('every status tab filters the signed-in collection', function (ReadingStatus $status) {
    $reader = User::factory()->create();

    foreach (ReadingStatus::cases() as $case) {
        Book::factory()->for($reader)->create(['title' => 'Volume '.$case->value, 'status' => $case]);
    }

    Livewire::actingAs($reader)->test('pages::library')
        ->set('status', $status->value)
        ->assertViewHas('books', fn ($books) => $books->total() === 1 && $books->first()->status === $status)
        ->set('status', '')
        ->assertViewHas('books', fn ($books) => $books->total() === 5);
})->with(ReadingStatus::cases());

test('search, status, favorites and available genres combine without leaking foreign genres', function () {
    $reader = User::factory()->create();
    $shared = Genre::factory()->shared()->create(['name' => 'Fantasy']);
    $private = $reader->genres()->create(['name' => 'My collection']);
    $foreign = Genre::factory()->create(['name' => 'Secret collection']);
    $attributes = ['status' => ReadingStatus::Reading, 'is_favorite' => true];
    $match = Book::factory()->for($reader)->create([...$attributes, 'title' => 'Moon garden']);
    $match->genres()->attach([$shared->id, $private->id]);
    $other = Book::factory()->for($reader)->create([...$attributes, 'title' => 'Moon stones']);
    $other->genres()->attach($shared);
    Book::factory()->for($reader)->create([...$attributes, 'title' => 'Sunrise'])->genres()->attach($private);
    Book::factory()->for($reader)->create([...$attributes, 'title' => 'Moon sea', 'is_favorite' => false])->genres()->attach($private);
    Book::factory()->for($reader)->create([...$attributes, 'title' => 'Moon lake', 'status' => ReadingStatus::Paused])->genres()->attach($private);

    Livewire::actingAs($reader)->test('pages::library')
        ->assertSee('Fantasy')->assertSee('My collection')->assertDontSee('Secret collection')
        ->set('search', 'Moon')->set('status', 'reading')->set('favorites', true)
        ->set('genre', (string) $shared->id)
        ->assertViewHas('books', fn ($books) => $books->total() === 2)
        ->set('genre', (string) $private->id)
        ->assertViewHas('books', fn ($books) => $books->sole()->is($match))
        ->set('genre', (string) $foreign->id)
        ->assertSee('No matching books')
        ->assertDontSee('Your bookshelf is empty')
        ->assertDontSee('Secret collection')
        ->call('clearFilters')
        ->assertViewHas('books', fn ($books) => $books->total() === 5);
});

test('the library uses stable ordering and only supported sort columns', function () {
    $reader = User::factory()->create();
    Book::factory()->count(3)->for($reader)->sequence(
        ['title' => 'Amber', 'author' => null, 'rating' => 5, 'created_at' => '2026-03-01', 'updated_at' => '2026-03-01'],
        ['title' => 'Cedar', 'author' => 'Alan', 'rating' => null, 'created_at' => '2026-01-01', 'updated_at' => '2026-05-01'],
        ['title' => 'Birch', 'author' => 'Zoey', 'rating' => 3, 'created_at' => '2026-02-01', 'updated_at' => '2026-04-01'],
    )->create();

    Livewire::actingAs($reader)->test('pages::library')
        ->assertSeeTextInOrder(['Amber', 'Birch', 'Cedar'])
        ->set('sort', 'updated')->assertSeeTextInOrder(['Cedar', 'Birch', 'Amber'])
        ->set('sort', 'title')->assertSeeTextInOrder(['Amber', 'Birch', 'Cedar'])
        ->set('sort', 'author')->assertSeeTextInOrder(['Cedar', 'Birch', 'Amber'])
        ->set('sort', 'rating')->assertSeeTextInOrder(['Amber', 'Birch', 'Cedar'])
        ->set('sort', 'title desc')->assertSeeTextInOrder(['Amber', 'Birch', 'Cedar']);
});

test('library pagination resets after each filter or sort change', function () {
    $reader = User::factory()->create();
    $genre = $reader->genres()->create(['name' => 'Reading group']);
    $books = Book::factory()->count(13)->for($reader)->create([
        'status' => ReadingStatus::Reading, 'is_favorite' => true, 'title' => 'Stories',
    ]);
    $genre->books()->attach($books);

    $page = Livewire::actingAs($reader)->test('pages::library')
        ->assertViewHas('books', fn ($page) => $page->count() === 12 && $page->first()->is($books->last()));

    foreach (['search' => 'Stories', 'status' => 'reading', 'genre' => (string) $genre->id, 'favorites' => true, 'sort' => 'rating'] as $property => $value) {
        $page->call('nextPage')
            ->assertViewHas('books', fn ($books) => $books->currentPage() === 2 && $books->count() === 1)
            ->set($property, $value)
            ->assertViewHas('books', fn ($books) => $books->currentPage() === 1 && $books->total() === 13);
    }
});

test('unknown progress is omitted and a known page zero is shown', function () {
    $book = Book::factory()->create(['title' => 'Cloud atlas', 'author' => 'Som', 'total_pages' => 100, 'cover_color' => '#F6F1E7']);

    $this->actingAs($book->user)->get('/library')
        ->assertSeeText('Cloud atlas')->assertSeeText('Som')->assertSee('#F6F1E7')
        ->assertDontSee('<progress', false);

    $book->update(['current_page' => 0]);
    $this->get('/library')->assertSee('value="0"', false)->assertSeeText('0%');
});

test('private cover contents are available only to the verified book owner', function () {
    Storage::fake('local');
    $book = Book::factory()->create();
    $book->cover_path = 'covers/reader.png';
    $book->save();
    Storage::disk('local')->put($book->cover_path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
    $url = route('library.cover', $book);

    $this->get($url)->assertRedirectToRoute('login');
    $this->actingAs(User::factory()->unverified()->create())->get($url)->assertRedirectToRoute('verification.notice');
    $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
    $this->actingAs($book->user)->get('/library')->assertSee($url)->assertDontSee($book->cover_path);
    $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');

    Storage::disk('local')->delete($book->cover_path);
    $this->get($url)->assertNotFound();

    Storage::disk('local')->put($book->cover_path, '<script>alert(1)</script>');
    $this->get($url)->assertNotFound();
});

test('edition search distinguishes copies with the same title and respects ownership', function () {
    $reader = User::factory()->create();
    $book = Book::factory()->for($reader)->create(['title' => 'Reflections', 'edition' => 'Tenth Anniversary Edition']);
    Book::factory()->for($reader)->create(['title' => 'Reflections', 'edition' => 'Second Edition']);
    Book::factory()->create(['edition' => 'Private anniversary copy']);

    Livewire::actingAs($reader)->test('pages::library')
        ->assertSeeText('Second Edition')
        ->set('search', 'anniversary')
        ->assertViewHas('books', fn ($books) => $books->sole()->is($book))
        ->assertSeeText('Tenth Anniversary Edition')
        ->assertDontSeeText('Private anniversary copy');
});
