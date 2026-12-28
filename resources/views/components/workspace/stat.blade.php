@props(['label', 'value'])

<div class="grid content-center gap-2 px-4 py-4 sm:px-6 lg:py-5 xl:px-7">
    <dt class="text-sm font-medium sm:text-base">{{ $label }}</dt>
    <dd class="font-editorial text-[clamp(2.5rem,4.35vw,4.5rem)] leading-none text-primary tabular-nums dark:text-paper">{{ $value }}</dd>
</div>
