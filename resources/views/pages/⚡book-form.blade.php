<?php

use App\Enums\CoverColor;
use App\Enums\ReadingStatus;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public ?int $bookId = null;

    #[Locked]
    public bool $hasCover = false;

    public string $title = '';
    public ?string $edition = null;

    public ?string $author = null;
    public string $status = ReadingStatus::PlanToRead->value;
    public ?string $totalPages = null;
    public ?string $isbn = null;
    public ?string $description = null;
    public string $color = '';
    public string $genreSearch = '';

    /** @var list<int> */
    public array $genreIds = [];

    public function mount(?Book $book = null): void
    {
        if (! $book?->exists) {
            Gate::authorize('create', Book::class);
            $this->color = Arr::random(CoverColor::cases())->value;

            return;
        }

        Gate::authorize('update', $book);
        $this->bookId = $book->id;
        $this->title = $book->title;
        $this->edition = $book->edition;
        $this->author = $book->author;
        $this->status = $book->status->value;
        $this->totalPages = $book->total_pages === null ? null : (string) $book->total_pages;
        $this->isbn = $book->isbn;
        $this->description = $book->description;
        $this->color = $book->cover_color;
        $this->hasCover = filled($book->cover_path);
        $this->genreIds = $book->genres()->pluck('genres.id')->all();
    }

    public function createGenre(): void
    {
        Gate::authorize('create', Genre::class);
        $this->genreSearch = trim($this->genreSearch);
        $this->validateOnly('genreSearch', ['genreSearch' => ['required', 'string', 'max:100']], [], ['genreSearch' => 'genre name']);

        $reader = auth()->user();
        $name = $this->genreSearch;
        $duplicate = $reader->availableGenres()->pluck('name')
            ->contains(fn (string $existing): bool => Str::lower($existing) === Str::lower($name));

        if ($duplicate) {
            $this->addError('genreSearch', __('That genre already exists. Select it from the list.'));

            return;
        }

        try {
            $genre = $reader->genres()->create(['name' => $name]);
        } catch (UniqueConstraintViolationException|ValidationException $exception) {
            $this->addError('genreSearch', __('That genre already exists. Select it from the list.'));

            return;
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('genreSearch', __('Could not create the genre. Please try again.'));

            return;
        }

        $this->genreIds[] = $genre->id;
        $this->genreSearch = '';
        $this->dispatch('notify', message: __('Genre created and selected.'));
    }

    public function save(): void
    {
        $this->title = trim($this->title);
        $this->edition = Str::trim($this->edition ?? '');
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'edition' => ['nullable', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(ReadingStatus::class)],
            'totalPages' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'isbn' => ['nullable', 'string', 'max:32'],
            'description' => ['nullable', 'string', 'max:16383'],
            'color' => ['required', 'regex:/^#[a-fA-F0-9]{6}$/D'],
            'genreIds' => ['array', 'list'],
            'genreIds.*' => ['integer', 'min:1', 'distinct'],
        ], ['color.regex' => __('Enter a six-digit HEX color, such as #233E35.')]);

        $reader = auth()->user();
        $submission = 'library.save.'.$reader->id.'.'.$this->getId();
        if (! Cache::add($submission, true, 60)) {
            return;
        }

        try {
            DB::transaction(function () use ($reader): void {
                $book = $this->bookId === null
                    ? $reader->books()->make()
                    : $reader->books()->lockForUpdate()->findOrFail($this->bookId);
                Gate::authorize($book->exists ? 'update' : 'create', $book);

                if ($book->current_page !== null && ($this->totalPages ?? 0) < $book->current_page) {
                    throw ValidationException::withMessages(['totalPages' => __('Total pages must be at least :page to keep your reading progress.', ['page' => $book->current_page])]);
                }

                $genres = $reader->availableGenres()->whereKey($this->genreIds)->lockForUpdate()->get();
                if ($genres->count() !== count($this->genreIds)) {
                    throw ValidationException::withMessages(['genreIds' => __('Choose only genres available in your library.')]);
                }

                foreach ($genres as $genre) {
                    Gate::authorize('assign', [$genre, $book]);
                }

                $book->fill([
                    'title' => $this->title,
                    'edition' => $this->edition,
                    'author' => filled($this->author) ? trim($this->author) : null,
                    'status' => $this->status,
                    'total_pages' => filled($this->totalPages) ? (int) $this->totalPages : null,
                    'isbn' => filled($this->isbn) ? trim($this->isbn) : null,
                    'description' => filled($this->description) ? $this->description : null,
                    'cover_color' => $this->color,
                ])->save();

                $book->genres()->sync($genres->modelKeys());
            });
        } catch (Throwable $exception) {
            Cache::forget($submission);
            if ($exception instanceof ValidationException || $exception instanceof Illuminate\Auth\Access\AuthorizationException || $exception instanceof Illuminate\Database\Eloquent\ModelNotFoundException) {
                throw $exception;
            }

            report($exception);
            $this->addError('save', __('Your book could not be saved. Please try again.'));

            return;
        }

        session()->flash('libraryMessage', $this->bookId ? __('Changes saved.') : __('Book added to your library.'));
        $this->redirectRoute('library', navigate: true);
    }

    public function with(): array
    {
        return [
            'genres' => auth()->user()->availableGenres()->orderBy('name')->get(['id', 'name']),
            'statuses' => ReadingStatus::cases(),
            'colors' => CoverColor::cases(),
        ];
    }
}; ?>

<form wire:submit="save" class="book-editor" novalidate>
    <h1 class="mb-6 font-editorial text-[clamp(2.5rem,4vw,4rem)] leading-none tracking-tight lg:mb-8">
        {{ $bookId ? __('Edit book') : __('Add a book') }}
    </h1>
    <div class="book-editor-columns">
        <x-library.cover-editor :$colors :$hasCover :$bookId :$title :$author :$color />

        <div class="book-editor-panel flex min-w-0 flex-col justify-between gap-7">
            <div class="grid min-w-0 gap-5">
                <div>
                    <label class="mb-2 block font-semibold" for="book-title">{{ __('Book title') }} <span class="text-danger" aria-hidden="true">*</span></label>
                    <x-ui.input id="book-title" wire:model="title" required maxlength="255" autocomplete="off" />
                </div>
                <x-ui.input wire:model="edition" :label="__('Edition (optional)')" :placeholder="__('e.g. Second Edition')" maxlength="255" />
                <x-ui.input wire:model="author" :label="__('Author')" maxlength="255" />
                <x-ui.select wire:model="status" :label="__('Reading status')">
                    @foreach ($statuses as $option)
                        <option value="{{ $option->value }}">{{ __($option->label()) }}</option>
                    @endforeach
                </x-ui.select>
                <x-library.genre-picker :$genres />

                <div class="grid min-w-0 gap-5 sm:grid-cols-2">
                    <x-ui.input wire:model="totalPages" type="number" min="1" step="1" inputmode="numeric" :label="__('Total pages (optional)')" />
                    <x-ui.input wire:model="isbn" maxlength="32" :label="__('ISBN (optional)')" />
                </div>
                <x-ui.textarea wire:model="description" rows="4" maxlength="16383" :label="__('Description (optional)')" />
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-line pt-5 sm:gap-5">
                @error('save') <p class="w-full text-sm text-danger" role="alert">{{ $message }}</p> @enderror
                <a class="ui-focus inline-flex min-h-11 items-center justify-center rounded-control border border-control-line px-5 text-sm font-semibold hover:bg-primary/10 sm:px-8" wire:navigate href="{{ route('library') }}">{{ __('Cancel') }}</a>
                <x-ui.button type="submit" loading-target="save" class="sm:px-7">
                    {{ $bookId ? __('Save changes') : __('Add to library') }}
                </x-ui.button>
            </div>
        </div>
    </div>
</form>
