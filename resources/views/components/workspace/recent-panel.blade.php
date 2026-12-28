@props(['title', 'message', 'icon'])

<section class="min-w-0 rounded-control border border-line dark:bg-surface">
    <h2 class="border-b border-line px-4 py-3 font-editorial text-[1.7rem] leading-tight tracking-tight sm:px-5">{{ $title }}</h2>
    <div class="flex min-h-28 items-center justify-center gap-4 p-4 text-base md:min-h-32 lg:gap-5 xl:text-lg">
        <x-ui.icon :name="$icon" class="size-10 text-muted [stroke-width:1.5] sm:size-11" />
        <p>{{ $message }}</p>
    </div>
</section>
