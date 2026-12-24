@props(['name'])

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" {{ $attributes->class('shrink-0') }}>
    @switch($name)
        @case('arrow-right')
            <path d="M4 12h15m-6-6 6 6-6 6" />
            @break
        @case('book-open')
            <path d="M12 7v13m0-13C9 4 5 4 3 5v13c3-1 6 0 9 2 3-2 6-3 9-2V5c-2-1-6-1-9 2Z" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('loader')
            <path d="M12 3a9 9 0 1 1-9 9" />
            @break
        @case('bookmark')
            <path d="M6 4h12v16l-6-4-6 4z" />
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('moon')
            <path d="M20.9 14.1A9 9 0 1 1 9.9 3.1a7 7 0 0 0 11 11Z" />
            @break
        @case('monitor')
            <rect x="3" y="4" width="18" height="13" rx="2" />
            <path d="M12 17v4m-4 0h8" />
            @break
        @case('pencil')
            <path d="m15 5 4 4M4 16 16 4a3 3 0 0 1 4 4L8 20l-5 1z" />
            @break
        @case('file-text')
            <path d="M14 3H5v18h14V8zm0 0v5h5M8 12h8m-8 4h6" />
            @break
        @case('sun')
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5" />
            @break
        @case('plus')
            <path d="M5 12h14m-7-7v14" />
            @break
    @endswitch
</svg>
