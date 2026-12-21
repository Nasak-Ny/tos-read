<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name') : config('app.name') }}
</title>

@include('partials.brand-icons')
@include('partials.appearance')

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
