<?php

use App\Enums\ReadingStatus;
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
            'id', 'user_id', 'title', 'author', 'status', 'cover_color', 'cover_path',
            'rating', 'is_favorite', 'current_page', 'total_pages',
        ]);
        $search = trim(mb_substr($this->search, 0, 255));

        if ($search !== '') {
            $pattern = '%'.strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $isbn = str_replace(['-', ' '], '', $pattern);

            $books->where(function (Builder $query) use ($pattern, $isbn): void {
                $query->whereRaw("title LIKE ? ESCAPE '!'", [$pattern])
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
                <x-ui.button disabled title="{{ __('Book creation is coming soon') }}">
                    <x-ui.icon name="plus" class="size-5" />
                    {{ __('Add a book') }}
                </x-ui.button>
            </x-slot:actions>
        </x-workspace.page-heading>
    </div>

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
</div>
