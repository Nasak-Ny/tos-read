@props(['icon', 'heading'])

<div {{ $attributes->class('landing-demo-card') }}>
    <p class="flex items-center gap-2 font-semibold">
        <x-ui.icon :name="$icon" class="size-4" />
        <span>{{ $heading }}</span>
    </p>
    {{ $slot }}
</div>
