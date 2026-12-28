@props(['label', 'triggerClass' => '', 'panelClass' => 'inset-e-0 top-full mt-2'])

<details
    {{ $attributes->class('relative') }}
    x-data="{
        close() {
            this.$el.open = false;
            this.$refs.trigger.focus({ preventScroll: true });
        },
    }"
    x-on:click.outside="$el.open = false"
    x-on:keydown.escape.stop="if ($el.open) close()"
    x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) $el.open = false"
>
    <summary x-ref="trigger" aria-label="{{ $label }}" class="ui-focus flex min-h-11 cursor-pointer list-none items-center rounded-control [&::-webkit-details-marker]:hidden {{ $triggerClass }}">
        {{ $trigger }}
    </summary>

    <div class="absolute z-40 grid w-60 max-w-[calc(100vw-2rem)] gap-1 rounded-card border border-line bg-surface p-2 text-sm text-foreground shadow-card {{ $panelClass }}">
        {{ $slot }}
    </div>
</details>
