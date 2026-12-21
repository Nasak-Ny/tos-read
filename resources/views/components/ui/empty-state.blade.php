@props(['heading', 'description' => null, 'icon' => 'book-open'])

<div {{ $attributes->class('flex flex-col items-center gap-3 rounded-card border border-dashed border-line bg-surface px-5 py-8 text-center sm:py-10') }}>
    <span class="grid size-11 place-items-center rounded-control bg-primary/10 text-primary">
        <x-ui.icon :name="$icon" class="size-5" />
    </span>
    <h3 class="text-xl font-semibold text-foreground">{{ $heading }}</h3>
    @if ($description)
        <p class="max-w-sm text-sm leading-relaxed text-muted">{{ $description }}</p>
    @endif
    @unless ($slot->isEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @endunless
</div>
