@props(['href'])

<a href="{{ $href }}" {{ $attributes->class('ui-focus rounded-sm text-sm font-semibold text-primary underline decoration-primary/35 underline-offset-4 motion-safe:transition-colors motion-safe:duration-200 hover:decoration-current') }} wire:navigate>
    {{ $slot }}
</a>
