@props(['name'])

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" {{ $attributes->class('shrink-0') }}>
    @switch($name)
        @case('chevron-up')
            <path d="m6 15 6-6 6 6" />
            @break
        @case('search')
            <circle cx="10.5" cy="10.5" r="7.5" /><path d="m16 16 5 5" />
            @break
        @case('heart')
            <path d="M20.8 4.9a5.5 5.5 0 0 0-7.8 0L12 6l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.3a5.5 5.5 0 0 0 0-7.8Z" />
            @break
        @case('grid')
            <rect x="3" y="3" width="7" height="7" rx="1" /><rect x="14" y="3" width="7" height="7" rx="1" />
            <rect x="3" y="14" width="7" height="7" rx="1" /><rect x="14" y="14" width="7" height="7" rx="1" />
            @break
        @case('list')
            <path d="M8 5h13M8 12h13M8 19h13M3 5h.5M3 12h.5M3 19h.5" />
            @break
        @case('star')
            <path d="m12 2 3 6.35 7 1-5.1 4.9 1.2 7-6.1-3.3-6.1 3.3 1.2-7L2 9.35l7-1L12 2Z" />
            @break
        @case('home')
            <path d="m2 11 10-9 10 9m-18-1v11h6v-7h4v7h6V10" />
            @break
        @case('settings')
            <path d="m9 4 .6-2h4.8l.6 2 2.5 1.5 2-.5 2.4 4-1.7 1.5v3L22 15l-2.5 4-2-.5L15 20l-.6 2H9.6L9 20l-2.5-1.5-2 .5L2 15l1.8-1.5v-3L2 9l2.5-4 2 .5Z" />
            <circle cx="12" cy="12" r="3.5" />
            @break
        @case('panel-left')
            <rect x="2.5" y="4" width="19" height="16" rx="2" /><path d="M9 4v16" />
            @break
        @case('chevron-right')
            <path d="m9 6 6 6-6 6" />
            @break
        @case('more')
            <path stroke-width="3.5" d="M5 12h.01M12 12h.01M19 12h.01" />
            @break
        @case('user')
            <circle cx="12" cy="7" r="4" /><path d="M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2" />
            @break
        @case('logout')
            <path d="M10 4H4v16h6m-1-8h12m-5-5 5 5-5 5" />
            @break
        @case('shield')
            <path d="M12 2 4 5v6c0 5 3 8 8 11 5-3 8-6 8-11V5Z M9 12l2 2 4-5" />
            @break
        @case('notebook')
            <rect x="5" y="3" width="15" height="18" rx="2" /><path d="M3 7h4m-4 5h4m-4 5h4m3-9h6m-6 4h4" />
            @break
        @case('trash')
            <path d="M3 6h18M9 6V3h6v3m-10 0 1 15h12l1-15M10 10v7m4-7v7" />
            @break
        @case('close')
            <path d="m5 5 14 14M5 19 19 5" />
            @break
        @case('copy')
            <rect x="8" y="8" width="13" height="13" rx="2" /><path d="M16 5V3H3v13h2" />
            @break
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
        @case('eye')
            <path d="M2.1 12.5a1 1 0 0 1 0-1 11 11 0 0 1 19.8 0 1 1 0 0 1 0 1 11 11 0 0 1-19.8 0" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('eye-off')
            <path d="M10.7 5.1a11 11 0 0 1 11.2 6.4 1 1 0 0 1 0 1 11 11 0 0 1-1.7 2.5M6.6 6.6a11 11 0 0 0-4.5 4.9 1 1 0 0 0 0 1 11 11 0 0 0 15.3 4.9M9.9 9.9a3 3 0 0 0 4.2 4.2M2 2l20 20" />
            @break
        @case('fingerprint')
            <path d="M2 12a10 10 0 0 1 20 0m-17 3v-3a7 7 0 0 1 14 0v2m-2 5c.6-1.5 1-3.2 1-5m-4 7c1-2 2-5 2-9a4 4 0 0 0-8 0v2c0 2-.6 4-1.9 5.5M11 22c1.4-2.4 2-5.5 2-9v-1a1 1 0 0 0-2 0v1c0 2.6-.5 5.4-1.8 7.5" />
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
