<div class="mb-6 flex flex-wrap items-center justify-between gap-4 lg:mb-8">
    <h1 class="min-w-0 font-editorial text-[clamp(2.5rem,4vw,4.25rem)] leading-[1.06] tracking-tight text-balance [overflow-wrap:anywhere]">{{ $slot }}</h1>
    @isset($actions)
        <div class="flex flex-wrap gap-3">{{ $actions }}</div>
    @endisset
</div>
