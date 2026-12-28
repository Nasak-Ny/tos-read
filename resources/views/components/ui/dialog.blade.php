@props(['id', 'heading', 'visible', 'close'])

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-heading"
    class="ui-dialog"
    wire:ignore.self
    x-data
    x-effect="if ({{ $visible }} && !$el.open) $el.showModal(); if (!({{ $visible }}) && $el.open) $el.close()"
    x-on:cancel.prevent="{{ $close }}"
    x-on:click.self="{{ $close }}"
>
    <div class="grid min-w-0 gap-5">
        <div class="flex items-start justify-between gap-3">
            <h2 id="{{ $id }}-heading" class="settings-heading">{{ $heading }}</h2>
            <button type="button" x-on:click="{{ $close }}" class="ui-focus -me-2 grid size-11 shrink-0 place-items-center rounded-control text-muted hover:bg-primary/10" aria-label="{{ __('Close dialog') }}">
                <x-ui.icon name="close" class="size-5" />
            </button>
        </div>

        {{ $slot }}
    </div>
</dialog>
