@props(['cover', 'title', 'color'])

<li {{ $attributes->class('landing-book') }}>
    <div class="landing-book-turn" data-library-book>
        <x-ui.book :cover="asset('images/landing/books/'.$cover)" :$title :$color />
    </div>
</li>
