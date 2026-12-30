<?php

use App\Enums\CoverColor;
use App\Enums\ReadingStatus;
use App\Models\Book;
use App\Models\BookChapter;
use App\Models\Genre;
use App\Models\ReadingUpdate;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('book pages require verified access and exclude another library', function () {
    $book = Book::factory()->create();
    foreach (['/library/create', "/library/{$book->id}/edit"] as $path) {
        auth()->logout();
        $this->get($path)->assertRedirectToRoute('login');
        $this->actingAs(User::factory()->unverified()->create())->get($path)->assertRedirectToRoute('verification.notice');
    }

    $this->actingAs(User::factory()->create())->get(route('library.edit', $book))->assertForbidden();
    $this->actingAs($book->user)->get(route('library.edit', $book))->assertOk()->assertSee('Save changes');
    $this->get(route('library.create'))->assertOk()->assertSee('Add to library');
    $this->get('/dashboard')->assertSee(route('library.create'));
});

test('a title alone creates one owned book and keeps its initial palette color', function () {
    $reader = User::factory()->create();
    $form = Livewire::actingAs($reader)->test('pages::book-form');
    $color = $form->get('color');

    expect($color)->toBeIn(array_column(CoverColor::cases(), 'value'));
    $form->set('title', 'តោះអាន — ជីវិត')
        ->call('save')->assertHasNoErrors()->assertRedirectToRoute('library');

    $book = $reader->books()->sole();
    expect($book->title)->toBe('តោះអាន — ជីវិត');
    expect($book->status)->toBe(ReadingStatus::PlanToRead);
    expect($book->cover_color)->toBe($color);
    expect($book->cover_path)->toBeNull();
    expect($book->total_pages)->toBeNull();

    $form->call('save');
    $this->assertDatabaseCount('books', 1);
});

test('book validation rejects invalid fields and duplicate genre IDs', function () {
    $reader = User::factory()->create();
    $genre = $reader->genres()->create(['name' => 'Travel writing']);
    Livewire::actingAs($reader)->test('pages::book-form')
        ->set('title', '  ')->set('author', str_repeat('a', 256))
        ->set('totalPages', '1.5')->set('status', 'invalid')
        ->set('color', '#123')->set('isbn', str_repeat('0', 33))
        ->set('genreIds', [$genre->id, $genre->id])->call('save')
        ->assertHasErrors(['title', 'author', 'totalPages', 'status', 'color', 'isbn', 'genreIds.0'])
        ->set('totalPages', '0')->set('color', '#QQQQQQ')->call('save')
        ->assertHasErrors(['totalPages', 'color']);

    $this->assertDatabaseCount('books', 0);
});

test('readers can select shared and private genres and create their own without duplication', function () {
    $reader = User::factory()->create();
    $shared = Genre::factory()->shared()->create(['name' => 'Poetry']);
    $foreign = Genre::factory()->create(['name' => 'Private collection']);
    $form = Livewire::actingAs($reader)->test('pages::book-form')
        ->assertSee('Poetry')->assertDontSee('Private collection')
        ->set('genreSearch', ' poetry ')->call('createGenre')->assertHasErrors('genreSearch')
        ->set('genreSearch', 'បុរាណ')->call('createGenre')->assertHasNoErrors();

    $custom = $reader->genres->sole();
    expect($custom->name)->toBe('បុរាណ');
    $form->assertSet('genreIds', [$custom->id])
        ->set('genreSearch', 'Personal essays')->call('createGenre')
        ->set('genreSearch', 'PERSONAL ESSAYS')->call('createGenre')->assertHasErrors('genreSearch')
        ->set('title', 'Khmer literature')->set('genreIds', [$shared->id, $foreign->id])
        ->call('save')->assertHasErrors('genreIds');

    $this->assertDatabaseCount('books', 0);
    $form->set('genreIds', [$shared->id, $custom->id])->set('color', '#Bd8012')
        ->set('status', ReadingStatus::Reading->value)->set('title', 'Khmer literature')
        ->set('totalPages', '300')->set('author', 'អ្នកនិពន្ធ')->set('isbn', '978-00012')
        ->set('description', 'ពាក្យ & words')->call('save')->assertHasNoErrors()->assertRedirectToRoute('library');

    $saved = $reader->books()->sole();
    expect($saved->genres->modelKeys())->toEqualCanonicalizing([$shared->id, $custom->id]);
    expect($saved->cover_color)->toBe('#Bd8012');
    expect($saved->author)->toBe('អ្នកនិពន្ធ');
    expect($saved->description)->toBe('ពាក្យ & words');
    expect($saved->isbn)->toBe('978-00012');
    expect($saved->total_pages)->toBe(300);
    expect($saved->status)->toBe(ReadingStatus::Reading);
});

test('editing preserves uploads, protects reading progress and synchronizes authorized genres', function () {
    $book = Book::factory()->create(['current_page' => 45, 'total_pages' => 100, 'cover_color' => '#AF5577']);
    $genre = $book->user->genres()->create(['name' => 'Test genre']);
    $foreign = Genre::factory()->create();
    $book->genres()->attach($genre);
    $book->cover_path = 'covers/test.png';
    $book->save();

    $form = Livewire::actingAs($book->user)->test('pages::book-form', ['book' => $book])
        ->assertSet('color', '#AF5577')->assertSet('genreIds', [$genre->id])
        ->assertSee(route('library.cover', $book))
        ->set('title', 'Second edition')
        ->set('totalPages', '44')->call('save')->assertHasErrors('totalPages')
        ->set('totalPages', null)->call('save')->assertHasErrors('totalPages')
        ->set('totalPages', '45')->set('genreIds', [$foreign->id])->call('save')->assertHasErrors('genreIds');

    expect($book->refresh()->genres->sole()->is($genre))->toBeTrue();
    expect($book->total_pages)->toBe(100);
    $form->set('genreIds', [])->call('save')->assertHasNoErrors()->assertRedirectToRoute('library');

    expect($book->refresh()->title)->toBe('Second edition');
    expect($book->genres)->toBeEmpty();
    expect($book->current_page)->toBe(45);
    expect($book->cover_path)->toBe('covers/test.png');
    expect($book->cover_color)->toBe('#AF5577');
});

test('favorites can be set and removed while the favorites filter is active', function () {
    $book = Book::factory()->create();
    $page = Livewire::actingAs($book->user)->test('pages::library')
        ->call('setFavorite', $book->id, true)->assertHasNoErrors();
    expect($book->refresh()->is_favorite)->toBeTrue();
    $page->set('favorites', true)->assertSeeText($book->title)
        ->call('setFavorite', $book->id, false)
        ->assertSeeText('No matching books');
    expect($book->refresh()->is_favorite)->toBeFalse();
});

test('other readers cannot edit, favorite or delete a book', function () {
    $book = Book::factory()->create();
    $reader = User::factory()->create();

    Livewire::actingAs($reader)->test('pages::book-form', ['book' => $book])->assertForbidden();
    Livewire::actingAs($reader)->test('pages::library')->call('setFavorite', $book->id, true)->assertNotFound();
    Livewire::actingAs($reader)->test('pages::library')->call('confirmDelete', $book->id)->assertNotFound();
    Livewire::actingAs($reader)->test('pages::library')->call('deleteBook')->assertNotFound();

    $this->assertModelExists($book);
    expect($book->refresh()->is_favorite)->toBeFalse();
});

test('confirmed deletion removes only the selected book, its dependents and private cover', function () {
    Storage::fake('local');
    $book = Book::factory()->create(['title' => 'The Quiet Hour']);
    $chapter = BookChapter::factory()->for($book)->create();
    $book->currentChapter()->associate($chapter)->save();
    $update = ReadingUpdate::factory()->for($book)->for($chapter)->create();
    $genre = $book->user->genres()->create(['name' => 'Poetry anthology']);
    $book->genres()->attach($genre);
    $book->cover_path = 'covers/reader.png';
    $book->save();
    Storage::disk('local')->put($book->cover_path, 'cover');
    Storage::disk('local')->put('covers/other.png', 'untouched');

    $library = Livewire::actingAs($book->user)->test('pages::library')
        ->call('confirmDelete', $book->id)->assertSeeText('The Quiet Hour')
        ->call('cancelDelete');
    $this->assertModelExists($book);
    Storage::disk('local')->assertExists($book->cover_path);

    $library->call('confirmDelete', $book->id)->call('deleteBook')->assertHasNoErrors()
        ->assertSeeText('Your bookshelf is empty');
    $this->assertModelMissing($book);
    $this->assertModelMissing($chapter);
    $this->assertModelMissing($update);
    $this->assertModelExists($genre);
    $this->assertDatabaseCount('book_genre', 0);
    Storage::disk('local')->assertMissing($book->cover_path);
    Storage::disk('local')->assertExists('covers/other.png');
});

test('deleting a book never removes a shared file or a path outside the cover directory', function () {
    Storage::fake('local');
    $reader = User::factory()->create();
    $shared = Book::factory()->create(['cover_path' => 'covers/keep.webp']);

    foreach ([$shared->cover_path, 'documents/keep.png', 'covers/../documents/keep.png'] as $path) {
        Storage::disk('local')->put($path, 'keep');
        $book = Book::factory()->for($reader)->create(['cover_path' => $path]);
        Livewire::actingAs($reader)->test('pages::library')
            ->call('confirmDelete', $book->id)->call('deleteBook')->assertHasNoErrors();
    }

    Storage::disk('local')->assertExists(['covers/keep.webp', 'documents/keep.png']);
});

test('an edition can be saved, edited and cleared without changing the book title', function () {
    $reader = User::factory()->create();
    Livewire::actingAs($reader)->test('pages::book-form')
        ->assertSeeInOrder(['Book title', 'Edition (optional)', 'Author'])
        ->assertSee('e.g. Second Edition')
        ->set('title', 'The Quiet Hour')->set('edition', '  បោះពុម្ពលើកទី២  ')
        ->call('save')->assertHasNoErrors();

    $book = $reader->books()->sole();
    expect($book->edition)->toBe('បោះពុម្ពលើកទី២');

    Livewire::test('pages::book-form', ['book' => $book])
        ->assertSet('edition', $book->edition)
        ->set('edition', 'Revised and Expanded Edition')->call('save')->assertHasNoErrors();
    expect($book->refresh()->edition)->toBe('Revised and Expanded Edition');

    Livewire::test('pages::book-form', ['book' => $book])
        ->set('edition', " \t\u{3000} ")->call('save')->assertHasNoErrors();
    expect($book->refresh()->edition)->toBeNull();
    expect($book->title)->toBe('The Quiet Hour');
});

test('the edition limit counts Unicode characters', function () {
    $reader = User::factory()->create();
    $edition = str_repeat('書', 255);

    Livewire::actingAs($reader)->test('pages::book-form')
        ->set('title', 'Essays')->set('edition', $edition.'a')->call('save')->assertHasErrors(['edition' => 'max'])
        ->set('edition', $edition)->call('save')->assertHasNoErrors();

    expect($reader->books()->sole()->edition)->toBe($edition);
});
