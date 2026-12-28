@props(['title', 'author' => null, 'status' => null, 'cover' => null, 'color' => 'var(--color-forest)', 'thickness' => 20, 'href' => null, 'progress' => null, 'total' => 100])

<article {{ $attributes->class('book-card relative grid min-w-0 content-start gap-4') }}>
    <div class="book-stage ui-focus" @unless ($href) tabindex="0" role="img" aria-label="{{ __('Cover of :title', ['title' => $title]) }}" @endunless>
        <x-ui.book :$title :$cover :$color :$thickness />
    </div>

    <div class="grid gap-1">
        <h3 class="text-xl font-semibold [overflow-wrap:anywhere]">
            @if ($href)
                <a href="{{ $href }}" class="ui-focus rounded-control after:absolute after:inset-0">{{ $title }}</a>
            @else
                {{ $title }}
            @endif
        </h3>
        @if ($author)
            <p class="text-sm text-muted">{{ $author }}</p>
        @endif
        @if ($status)
            <span class="text-sm text-primary">{{ $status }}</span>
        @endif
        @if ($progress !== null)
            <x-ui.progress :value="$progress" :max="$total" :label="__(':read / :total pages', ['read' => $progress, 'total' => $total])" />
        @endif
    </div>
</article>
