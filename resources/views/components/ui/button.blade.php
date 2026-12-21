@props(['variant' => 'primary', 'type' => 'button', 'loading' => false, 'loadingTarget' => null])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'border-control-line bg-surface text-foreground hover:bg-canvas',
        'ghost' => 'border-transparent text-primary hover:bg-primary/10',
        'danger' => 'border-transparent bg-danger text-on-danger hover:bg-danger/90',
        default => 'border-transparent bg-primary text-on-primary hover:bg-primary/90',
    };

    $buttonAttributes = [
        'type' => $type,
        'disabled' => $loading ?: null,
        'aria-busy' => $loading ? 'true' : null,
        'wire:loading.attr' => $loadingTarget ? 'disabled' : null,
        'wire:target' => $loadingTarget,
    ];

    if ($loading) {
        $attributes = $attributes->except(['disabled', 'aria-busy']);
    }
@endphp

<button {{ $attributes->class(["ui-focus inline-flex min-h-11 items-center justify-center gap-2 rounded-control border px-4 py-2.5 text-sm font-semibold disabled:cursor-not-allowed disabled:opacity-60 motion-safe:transition-colors motion-safe:duration-200", $variantClasses])->merge($buttonAttributes) }}>
    @if ($loading)
        <x-ui.icon name="loader" class="size-4 motion-safe:animate-spin" />
    @elseif ($loadingTarget)
        <span wire:loading wire:target="{{ $loadingTarget }}">
            <x-ui.icon name="loader" class="size-4 motion-safe:animate-spin" />
        </span>
    @endif

    {{ $slot }}
</button>
