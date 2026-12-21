@props(['variant' => 'icon', 'alt' => ''])

@php
    [$filename, $size] = $variant === 'square' ? ['logo-brand.svg', 1254] : ['favicon.svg', 256];
@endphp

<img src="{{ asset('images/brand/'.$filename) }}" alt="{{ $alt }}" width="{{ $size }}" height="{{ $size }}" {{ $attributes->class('object-contain') }}>
