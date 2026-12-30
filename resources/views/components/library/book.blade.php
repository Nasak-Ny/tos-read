@props(['book'])

@php($progress = $book->reading_progress)

<div class="book-stage ui-focus" tabindex="0" role="img" aria-label="{{ __('Cover of :title', ['title' => $book->title]) }}">
    <x-ui.book :title="$book->title" :author="$book->author" :color="$book->cover_color"
        :cover="$book->cover_path ? route('library.cover', $book) : null" personal />
</div>
<div class="library-metadata min-w-0">
    <h2 class="line-clamp-2 font-editorial text-[clamp(1.3rem,1.62vw,1.7rem)] leading-[1.1] [overflow-wrap:anywhere]" title="{{ $book->title }}">{{ $book->title }}</h2>
    @if (filled($book->author))
        <p class="mt-1 line-clamp-2 text-sm leading-snug text-muted [overflow-wrap:anywhere]">{{ $book->author }}</p>
    @endif
</div>

<div class="library-status flex min-w-0 items-center gap-2 text-sm">
    <span class="size-2.5 shrink-0 rounded-full" data-status="{{ $book->status->value }}" aria-hidden="true"></span>
    {{ __($book->status->label()) }}
</div>

<div class="library-progress">
    @if ($progress !== null)
        <div class="library-measure">
            <progress class="ui-progress min-w-0 flex-1" max="100" value="{{ $progress }}" aria-label="{{ __('Reading progress') }}"></progress>
            <span>{{ round($progress) }}%</span>
            <span class="library-pages text-muted">{{ __('(:current / :total pages)', ['current' => $book->current_page, 'total' => $book->total_pages]) }}</span>
        </div>
    @else
        <span class="library-unknown text-muted" aria-label="{{ __('Progress unavailable') }}">—</span>
    @endif
</div>

<div class="library-rating">
    @if ($book->rating !== null)
        <span class="sr-only">{{ __('Rated :rating out of 5', ['rating' => $book->rating]) }}</span>
        @for ($star = 1; $star <= 5; $star++)
            <x-ui.icon name="star" :class="$star <= $book->rating ? 'size-4 fill-current' : 'size-4 text-muted'" />
        @endfor
    @else
        <span class="text-muted" aria-label="{{ __('Unrated') }}">—</span>
    @endif
</div>

<span @class(['library-favorite', 'text-muted' => ! $book->is_favorite]) role="img" aria-label="{{ $book->is_favorite ? __('Favorite') : __('Not a favorite') }}">
    <x-ui.icon name="heart" :class="$book->is_favorite ? 'size-5 fill-current' : 'size-5'" />
</span>
