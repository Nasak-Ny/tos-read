@props(['compact' => false])

<fieldset x-data {{ $attributes->class(['flex items-stretch gap-1', 'rounded-full border border-control-line/60 bg-surface/50 p-0.5' => $compact, 'flex-wrap' => ! $compact]) }}>
    <legend class="sr-only">{{ __('Appearance') }}</legend>
    @foreach (['system' => ['monitor', __('System')], 'light' => ['sun', __('Light')], 'dark' => ['moon', __('Dark')]] as $mode => [$icon, $label])
        <label class="relative flex cursor-pointer" title="{{ $label }}">
            <input class="peer sr-only" type="radio" name="{{ $compact ? 'header-theme' : 'appearance' }}" value="{{ $mode }}" x-model="$store.appearance.preference">
            <span @class([
                'flex min-h-11 items-center justify-center gap-2 text-sm font-medium peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-primary motion-safe:transition-colors motion-safe:duration-200',
                'min-w-11 rounded-full hover:bg-primary/10 peer-checked:bg-honey/40 peer-checked:text-ink dark:peer-checked:bg-honey peer-checked:ring-1 peer-checked:ring-honey' => $compact,
                'rounded-control px-3 text-muted hover:text-foreground peer-checked:bg-primary peer-checked:text-on-primary' => ! $compact,
            ])>
                <x-ui.icon :name="$icon" class="size-5" />
                <span @class(['sr-only' => $compact])>{{ $label }}</span>
            </span>
        </label>
    @endforeach
</fieldset>
