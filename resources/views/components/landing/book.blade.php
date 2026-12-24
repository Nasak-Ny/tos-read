@props(['cover', 'title', 'color'])

<li {{ $attributes->class('landing-book') }} style="--book-cover: {{ $color }}">
    <div class="landing-book-turn" data-library-book>
        <div class="landing-book-object">
            <img src="{{ asset('images/landing/books/'.$cover) }}" alt="{{ $title }}" width="1024" height="1536" loading="lazy" decoding="async" class="landing-book-front">
            <span class="landing-book-back" aria-hidden="true"></span>
            <span class="landing-book-spine" aria-hidden="true"></span>
            <span class="landing-book-pages" aria-hidden="true"></span>
            <span class="landing-book-top" aria-hidden="true"></span>
        </div>
    </div>
</li>
