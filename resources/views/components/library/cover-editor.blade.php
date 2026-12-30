@props(['colors', 'hasCover', 'bookId', 'title', 'author', 'color'])

<section class="book-editor-panel book-preview min-w-0" aria-labelledby="cover-heading"
    x-data="{
        get hex() { return /^#[a-f0-9]{6}$/i.test($wire.color) ? $wire.color : '{{ $colors[0]->value }}' },
        get ink() {
            const [r, g, b] = this.hex.slice(1).match(/../g).map(pair => {
                const c = parseInt(pair, 16) / 255
                return c <= .04045 ? c / 12.92 : ((c + .055) / 1.055) ** 2.4
            })
            return .2126 * r + .7152 * g + .0722 * b > .179 ? '#000000' : '#FFFFFF'
        },
    }">
    <h2 id="cover-heading" class="text-xl font-semibold tracking-tight lg:text-2xl">{{ __('Cover preview') }}</h2>
    <div class="book-stage">
        <x-ui.book :title="$title" :author="$author" :color="$color" :thickness="34"
            :cover="$hasCover ? route('library.cover', $bookId) : null" personal preview
            x-bind:style="{ '--book-cover': hex, '--book-ink': ink }" />
    </div>
    <fieldset class="min-w-0">
        <legend class="sr-only">{{ __('Cover color') }}</legend>
        <div class="grid grid-cols-10 gap-1 sm:gap-2">
            @foreach ($colors as $swatch)
                <button type="button" class="book-swatch ui-focus" style="background-color: {{ $swatch->value }}"
                    aria-label="{{ __($swatch->name) }}" title="{{ __($swatch->name) }}"
                    x-bind:aria-pressed="$wire.color.toUpperCase() === '{{ $swatch->value }}'"
                    x-on:click="$wire.color = '{{ $swatch->value }}'">
                </button>
            @endforeach
        </div>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <label for="cover-color" class="text-sm font-medium">{{ __('Custom color') }}</label>
            <label class="ui-control relative flex h-10 w-16 cursor-pointer items-center justify-between gap-1 px-2 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-primary">
                <input class="absolute inset-0 size-full cursor-pointer opacity-0" type="color" aria-label="{{ __('Choose a custom color') }}"
                    x-bind:value="hex" x-on:input="$wire.color = $event.target.value.toUpperCase()">
                <span class="size-6 rounded-md border border-black/15" x-bind:style="{ backgroundColor: hex }"></span>
                <x-ui.icon name="chevron-down" class="size-4" />
            </label>
            <input class="ui-control ui-focus h-10 w-28 font-medium tabular-nums" aria-label="{{ __('Custom HEX color') }}"
                id="cover-color" maxlength="7" wire:model="color" spellcheck="false" autocomplete="off">
        </div>
        @error('color') <p class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p> @enderror
    </fieldset>
    <p class="mt-6 text-sm text-muted italic">
        {{ $hasCover ? __('Your uploaded cover stays in place. The color is saved for the fallback cover.') : __('Your cover updates as you type.') }}
    </p>
</section>
