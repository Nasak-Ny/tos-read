@props([
    'action',
    'submitLabel',
    'loadingLabel',
    'submitTest' => null,
    'variant' => 'primary',
])

<form
    action="{{ $action }}"
    method="POST"
    x-data="{ submitting: false }"
    x-on:submit="if (submitting) { $event.preventDefault() } else { submitting = true }"
    x-on:pageshow.window="submitting = false"
    {{ $attributes->class('grid gap-4') }}
>
    @csrf

    {{ $slot }}

    <x-ui.button :variant="$variant" type="submit" :data-test="$submitTest" class="w-full"
        x-bind:disabled="submitting" x-bind:aria-busy="submitting">
        <span x-show="!submitting">{{ $submitLabel }}</span>
        <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
            <x-ui.icon name="loader" class="size-4 motion-safe:animate-spin" />
            {{ $loadingLabel }}
        </span>
    </x-ui.button>
</form>
