@props(['variant' => 'neutral'])

@php
    $variantClasses = match ($variant) {
        'primary' => 'bg-primary text-on-primary',
        'honey' => 'bg-honey text-ink',
        'sage' => 'bg-sage text-ink',
        default => 'border border-line bg-canvas text-foreground',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs leading-4 font-semibold', $variantClasses]) }}>
    {{ $slot }}
</span>
