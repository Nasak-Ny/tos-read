@props(['variant' => 'horizontal', 'label' => 'Tos Read', 'appearance' => 'auto'])

@php
    [$filename, $width, $height] = match ($variant) {
        'stacked' => ['logo-stacked', 944, 625],
        default => ['logo-horizontal', 1700, 344],
    };
@endphp

<span role="img" aria-label="{{ $label }}" {{ $attributes->class('inline-block') }}>
    @if ($appearance === 'dark')
        <img src="{{ asset("images/brand/{$filename}-dark.svg") }}" alt="" width="{{ $width }}" height="{{ $height }}" class="block h-auto w-full">
    @else
        <img src="{{ asset("images/brand/{$filename}-light.svg") }}" alt="" width="{{ $width }}" height="{{ $height }}" class="block h-auto w-full dark:hidden">
        <img src="{{ asset("images/brand/{$filename}-dark.svg") }}" alt="" width="{{ $width }}" height="{{ $height }}" class="hidden h-auto w-full dark:block">
    @endif
</span>
