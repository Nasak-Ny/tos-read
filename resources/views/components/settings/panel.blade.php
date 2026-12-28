@props(['heading', 'description' => null])

<section {{ $attributes->class('settings-panel') }}>
    <div class="grid gap-1.5">
        <h2 class="settings-heading">{{ $heading }}</h2>
        @if ($description)
            <p class="settings-copy">{{ $description }}</p>
        @endif
    </div>

    {{ $slot }}
</section>
