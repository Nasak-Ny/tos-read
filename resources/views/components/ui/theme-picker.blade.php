<details
    class="relative"
    x-cloak
    x-data="{
        close() {
            this.$el.open = false;
            this.$refs.trigger.focus({ preventScroll: true });
        },
    }"
    x-on:click.outside="$el.open = false"
    x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) $el.open = false"
    x-on:keydown.escape.stop="if ($el.open) close()"
>
    <summary x-ref="trigger" aria-label="{{ __('Color theme') }}"
        class="ui-focus flex size-11 cursor-pointer list-none items-center justify-center rounded-control border border-line bg-surface text-primary motion-safe:transition-colors motion-safe:duration-200 hover:border-control-line [&::-webkit-details-marker]:hidden">
        <x-ui.icon name="sun" class="size-5 dark:hidden" />
        <x-ui.icon name="moon" class="hidden size-5 dark:block" />
    </summary>

    <fieldset class="absolute inset-e-0 top-full z-10 mt-2 grid w-36 gap-1 rounded-control border border-line bg-surface p-1.5 shadow-card">
        <legend class="sr-only">{{ __('Color theme') }}</legend>

        @foreach (['system' => ['monitor', __('System')], 'light' => ['sun', __('Light')], 'dark' => ['moon', __('Dark')]] as $theme => [$icon, $label])
            <label class="block cursor-pointer">
                <input type="radio" name="theme-preference" value="{{ $theme }}" class="peer sr-only" x-model="$store.appearance.preference"
                    x-on:click="if ($event.detail > 0) close()">
                <span class="ui-focus flex min-h-10 items-center gap-2 rounded-md px-2.5 text-sm text-foreground hover:bg-primary/5 peer-checked:bg-primary/10 peer-checked:text-primary peer-focus-visible:outline-2 peer-focus-visible:-outline-offset-2 peer-focus-visible:outline-primary">
                    <x-ui.icon :name="$icon" class="size-4" />
                    <span class="flex-1">{{ $label }}</span>
                    <span x-show="$store.appearance.preference === @js($theme)" class="size-4">
                        <x-ui.icon name="check" class="size-4" />
                    </span>
                </span>
            </label>
        @endforeach
    </fieldset>
</details>
