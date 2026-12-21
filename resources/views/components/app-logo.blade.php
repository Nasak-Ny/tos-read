@props(['sidebar' => false])

<a {{ $attributes->class('ui-focus inline-flex min-w-0 items-center rounded-control') }}>
    <x-brand.logo :class="$sidebar ? 'w-28 max-w-full' : 'w-32 max-w-full'" />
</a>
