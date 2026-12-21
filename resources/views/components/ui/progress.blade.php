@props(['value' => 0, 'max' => 100, 'label'])

@php
    $max = max(1, (float) $max);
    $value = min($max, max(0, (float) $value));
@endphp

<div class="grid gap-2">
    <div class="flex items-baseline justify-between gap-4 text-sm">
        <span class="font-medium text-foreground">{{ $label }}</span>
        <span class="text-muted tabular-nums" aria-hidden="true">{{ round($value / $max * 100) }}%</span>
    </div>
    <progress value="{{ $value }}" max="{{ $max }}" {{ $attributes->class('ui-progress')->merge(['aria-label' => $label]) }}></progress>
</div>
