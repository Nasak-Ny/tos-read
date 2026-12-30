<?php

use App\Enums\ReadingStatus;
use App\Models\Book;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('My Library')] class extends Component {
    use WithPagination;

    public string $search = '';

    public string $status = '';

    public string $genre = '';

    public bool $favorites = false;

    public string $sort = 'added';

    /** @var array{id: int, title: string}|null */
    #[Locked]
    public ?array $pendingDeletion = null;

    public function setFavorite(int $bookId, bool $favorite): void
    {
        $book = auth()->user()->books()->findOrFail($bookId);
        Gate::authorize('update', $book);

        try {
            $book->update(['is_favorite' => $favorite]);
        } catch (QueryException $exception) {
            report($exception);
            $this->addError('library', __('Could not update your favorites. Please try again.'));

            return;
        }

        $this->resetErrorBag('library');
        $this->dispatch('notify', message: $favorite ? __('Added to favorites.') : __('Removed from favorites.'));
    }

    public function confirmDelete(int $bookId): void
    {
        $book = auth()->user()->books()->findOrFail($bookId);
        Gate::authorize('delete', $book);
        $this->resetErrorBag('delete');
        $this->pendingDeletion = ['id' => $book->id, 'title' => $book->title];
    }

    public function cancelDelete(): void
    {
        $this->pendingDeletion = null;
        $this->resetErrorBag('delete');
    }

    public function deleteBook(): void
    {
        abort_if($this->pendingDeletion === null, 404);

        try {
            $path = DB::transaction(function (): ?string {
                $book = auth()->user()->books()->lockForUpdate()->findOrFail($this->pendingDeletion['id']);
                Gate::authorize('delete', $book);
                $book->delete();

                return $book->cover_path;
            });
        } catch (QueryException $exception) {
            report($exception);
            $this->addError('delete', __('Could not delete this book. Please try again.'));

            return;
        }

        $this->cancelDelete();
        $this->dispatch('notify', message: __('Book deleted.'));

        if (filled($path)) {
            try {
                if (preg_match('~^covers/[a-zA-Z0-9_/-]+\\.(?:jpe?g|png|webp|avif|gif)$~iD', $path)
                    && ! Book::query()->where('cover_path', $path)->exists()
                    && ! Storage::disk('local')->delete($path)) {
                    $this->addError('library', __('The book was deleted, but its cover could not be removed.'));
                }
            } catch (Throwable $exception) {
                report($exception);
                $this->addError('library', __('The book was deleted, but its cover could not be removed.'));
            }
        }
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'status', 'genre', 'favorites', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'status', 'genre', 'favorites');
        $this->resetPage();
    }

    public function with(): array
    {
        $reader = auth()->user();
        $books = $reader->books()->select([
            'id', 'user_id', 'title', 'edition', 'author', 'status', 'cover_color', 'cover_path',
            'rating', 'is_favorite', 'current_page', 'total_pages',
        ]);
        $search = trim(mb_substr($this->search, 0, 255));

        if ($search !== '') {
            $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $isbn = str_replace(['-', ' '], '', $pattern);

            $books->where(function (Builder $query) use ($pattern, $isbn): void {
                $query->whereRaw("title LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("edition LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("author LIKE ? ESCAPE '!'", [$pattern]);

                if ($isbn !== '%%') {
                    $query->orWhereRaw("replace(replace(isbn, '-', ''), ' ', '') LIKE ? ESCAPE '!'", [$isbn]);
                }
            });
        }

        if ($this->status !== '') {
            $books->where('status', $this->status);
        }

        if ($this->genre !== '') {
            $books->whereHas('genres', fn (Builder $genres) => $genres->whereKey($this->genre));
        }

        if ($this->favorites) {
            $books->where('is_favorite', true);
        }

        match ($this->sort) {
            'updated' => $books->latest('updated_at'),
            'title' => $books->orderBy('title'),
            'author' => $books->orderByRaw('author is null')->orderBy('author'),
            'rating' => $books->orderByDesc('rating'),
            default => $books->latest('created_at'),
        };

        $page = $books->orderByDesc('id')->paginate(12);

        if ($page->isEmpty() && $page->currentPage() > 1) {
            $this->setPage($page->lastPage());
            $page = $books->paginate(12);
        }

        return [
            'books' => $page,
            'statuses' => ReadingStatus::cases(),
            'genres' => $reader->availableGenres()->orderBy('name')->get(['id', 'name']),
            'hasBooks' => $page->total() > 0 || $reader->books()->exists(),
        ];
    }
}; ?>

<div x-data="{
    list: false,
    key: 'library.view.{{ auth()->id() }}',
    init() {
        try { this.list = localStorage.getItem(this.key) === 'list' } catch {}
    },
    setView(view) {
        this.list = view === 'list';
        try { localStorage.setItem(this.key, view) } catch {}
    },
}" x-bind:class="{ 'library-list': list }" class="library">
    <div class="library-heading">
        <x-workspace.page-heading>
            {{ __('My Library') }}
            <x-slot:actions>
                <a href="{{ route('library.create') }}" wire:navigate class="ui-focus inline-flex min-h-11 items-center gap-2 rounded-control bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary/90">
                    <x-ui.icon name="plus" class="size-5" />
                    {{ __('Add a book') }}
                </a>
            </x-slot:actions>
        </x-workspace.page-heading>
    </div>

    @error('library') <p role="alert" class="my-4 text-danger">{{ $message }}</p> @enderror
    <x-library.controls :$genres :$statuses :$status />

    <section id="library-results" aria-label="{{ __('Books') }}" class="relative">
        <div role="status" class="sr-only">{{ trans_choice(':count book|:count books', $books->total()) }}</div>
        <span wire:loading.delay class="absolute end-0 -top-5 text-sm text-muted">{{ __('Updating…') }}</span>

        @if (! $hasBooks)
            <x-ui.empty-state wire:key="empty-library" illustration="images/landing/book-stack.webp"
                :heading="__('Your bookshelf is empty')" :description="__('Add your first book to start your reading journal.')" />
        @elseif ($books->isEmpty())
            <x-ui.empty-state wire:key="no-matches" :heading="__('No matching books')" :description="__('Try a different search or clear your filters.')">
                <x-ui.button variant="secondary" wire:click="clearFilters">{{ __('Clear filters') }}</x-ui.button>
            </x-ui.empty-state>
        @else
            <div class="library-columns" aria-hidden="true">
                <span>{{ __('Book') }}</span><span>{{ __('Status') }}</span><span>{{ __('Progress') }}</span><span>{{ __('Rating') }}</span>
            </div>
            <ul class="library-shelf" wire:loading.class="opacity-60">
                @foreach ($books as $book)
                    <li wire:key="library-book-{{ $book->id }}" class="book-card library-book">
                        <x-library.book :$book />
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($books->hasPages())
            <x-library.pagination :$books />
        @endif
    </section>

    <x-ui.dialog id="delete-book" :heading="__('Delete book?')" visible="$wire.pendingDeletion !== null" close="$wire.cancelDelete()">
        @if ($pendingDeletion)
            <p class="[overflow-wrap:anywhere]">{{ __('Delete') }} <strong>{{ $pendingDeletion['title'] }}</strong> {{ __('and its reading history? This cannot be undone.') }}</p>
            @error('delete') <p role="alert" class="text-danger">{{ $message }}</p> @enderror
            <div class="flex flex-wrap justify-end gap-3">
                <x-ui.button variant="secondary" wire:click="cancelDelete" autofocus>{{ __('Cancel') }}</x-ui.button>
                <x-ui.button variant="danger" loading-target="deleteBook" wire:click="deleteBook">{{ __('Delete book') }}</x-ui.button>
            </div>
        @endif
    </x-ui.dialog>
</div>
