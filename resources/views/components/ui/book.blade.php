@props(['title', 'author' => null, 'personal' => false, 'cover' => null, 'color' => 'var(--color-forest)', 'thickness' => 20])

@php
    $color = preg_match('/^(?:#[a-f0-9]{3}(?:[a-f0-9]{3})?|var\\(--color-[a-z-]+\\))$/i', $color) ? $color : 'var(--color-forest)';
    $thickness = max(2, min(60, (int) $thickness));

    $ink = '#FFFFFF';
    if ($personal && strlen($color) === 7 && str_starts_with($color, '#')) {
        $channels = array_map(function (string $pair): float {
            $channel = hexdec($pair) / 255;

            return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($color, 1), 2));
        $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
        $ink = $luminance > 0.179 ? '#000000' : '#FFFFFF';
    }
@endphp

<div {{ $attributes->class('book-object') }} style="--book-cover: {{ $color }}; --book-thickness: {{ $thickness }}px">
    @if ($cover)
        <img src="{{ $cover }}" alt="{{ $title }}" width="1024" height="1536" loading="lazy" decoding="async"
            class="book-front" x-data x-on:error="$el.hidden = true" x-init="if ($el.complete && !$el.naturalWidth) $el.hidden = true">
    @endif
    <span class="book-front book-fallback" role="img" aria-label="{{ $title }}">
        @if ($personal)
            <span class="library-cover" style="color: {{ $ink }}">
                <span class="library-ornament" aria-hidden="true">✦</span>
                <span class="library-cover-title">{{ $title }}</span>
                <span class="library-cover-author">{{ $author }}</span>
            </span>
        @else
            <x-brand.mark variant="square" class="mx-auto w-1/3" />
            <span class="max-w-full text-balance font-editorial text-[16cqi] leading-none [overflow-wrap:anywhere]">{{ $title }}</span>
        @endif
    </span>
    <span class="book-back" aria-hidden="true"></span>
    <span class="book-spine" aria-hidden="true"></span>
    <span class="book-pages" aria-hidden="true"></span>
    <span class="book-top" aria-hidden="true"></span>
</div>
