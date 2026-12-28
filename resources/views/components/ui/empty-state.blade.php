@props(['heading', 'description' => null, 'icon' => 'book-open', 'illustration' => null])

<div {{ $attributes->class([
    'flex flex-col items-center gap-3 px-4 text-center',
    'py-8 lg:py-10' => $illustration,
    'rounded-card border border-dashed border-line bg-surface py-8 sm:py-10' => ! $illustration,
]) }}>
    @if ($illustration)
        <img class="workspace-stack mb-2" src="{{ asset($illustration) }}" alt="" width="1536" height="1024" decoding="async">
    @else
        <span class="grid size-11 place-items-center rounded-control bg-primary/10 text-primary">
            <x-ui.icon :name="$icon" class="size-5" />
        </span>
    @endif
    <h3 @class(['text-foreground', 'font-editorial text-[clamp(2rem,3.45vw,3.6rem)] leading-none tracking-tight text-balance' => $illustration, 'text-xl font-semibold' => ! $illustration])>{{ $heading }}</h3>
    @if ($description)
        <p @class(['text-muted', 'max-w-lg text-base lg:text-lg' => $illustration, 'max-w-sm text-sm leading-relaxed' => ! $illustration])>{{ $description }}</p>
    @endif
    @unless ($slot->isEmpty())
        <div class="mt-1">{{ $slot }}</div>
    @endunless
</div>
