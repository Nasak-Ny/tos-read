@props(['title', 'cover' => null, 'color' => 'var(--color-forest)', 'thickness' => 20])

@php
    $color = preg_match('/^(?:#[a-f0-9]{3}(?:[a-f0-9]{3})?|var\\(--color-[a-z-]+\\))$/i', $color) ? $color : 'var(--color-forest)';
    $thickness = max(2, min(60, (int) $thickness));
@endphp

<div {{ $attributes->class('book-object') }} style="--book-cover: {{ $color }}; --book-thickness: {{ $thickness }}px">
    @if ($cover)
        <img src="{{ $cover }}" alt="{{ $title }}" width="1024" height="1536" loading="lazy" decoding="async"
            class="book-front" x-data x-on:error="$el.hidden = true" x-init="if ($el.complete && !$el.naturalWidth) $el.hidden = true">
    @endif
    <span class="book-front book-fallback" role="img" aria-label="{{ $title }}">
        <x-brand.mark variant="square" class="mx-auto w-1/3" />
        <span class="max-w-full text-balance font-editorial text-[16cqi] leading-none [overflow-wrap:anywhere]">{{ $title }}</span>
    </span>
    <span class="book-back" aria-hidden="true"></span>
    <span class="book-spine" aria-hidden="true"></span>
    <span class="book-pages" aria-hidden="true"></span>
    <span class="book-top" aria-hidden="true"></span>
</div>
