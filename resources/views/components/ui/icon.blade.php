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
        @case('plus')
            <path d="M5 12h14m-7-7v14" />
            @break
    @endswitch
</svg>
