@props(['genres'])

<div wire:key="genre-picker-{{ $genres->count() }}" class="relative min-w-0" x-data="{
    open: false,
    active: 0,
    options: @js($genres),
    get term() { return $wire.genreSearch.trim().toLowerCase() },
    get matches() {
        return this.options.filter(option => !$wire.genreIds.includes(option.id) && option.name.toLowerCase().includes(this.term))
    },
    get canCreate() {
        return this.term && !this.options.some(option => option.name.toLowerCase() === this.term)
    },
    toggle(id) {
        $wire.genreIds = $wire.genreIds.includes(id)
            ? $wire.genreIds.filter(key => key !== id)
            : [...$wire.genreIds, id]
        $wire.genreSearch = ''
        this.active = 0
        this.$refs.search.focus()
    },
    move(direction) {
        this.open = true
        const count = this.matches.length + Number(!!this.canCreate)
        if (count) this.active = (this.active + direction + count) % count
        this.$nextTick(() => document.getElementById('genre-choice-'+this.active)?.scrollIntoView({block: 'nearest'}))
    },
    choose() {
        if (!this.open) { this.open = true; return }
        const option = this.matches[this.active]
        if (option) this.toggle(option.id)
        else if (this.canCreate) this.create()
    },
    async create() {
        if (this.busy) return
        this.busy = true
        try {
            await $wire.createGenre()
            this.active = 0
            this.open = false
        } finally { this.busy = false }
    },
    busy: false,
}" x-on:click.outside="open = false" x-on:keydown.escape.stop="open = false"
    x-on:focusout="if ($event.relatedTarget && !$el.contains($event.relatedTarget)) open = false">
    <label for="genre-name" class="mb-2 block font-semibold">{{ __('Genres') }}</label>
    <div class="ui-control flex min-h-12 flex-wrap items-center gap-2 py-1.5 focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-primary">
        <template x-for="genre in options.filter(option => $wire.genreIds.includes(option.id))" x-bind:key="genre.id">
            <button type="button" class="ui-focus inline-flex min-h-8 max-w-full items-center gap-2 rounded-md bg-sage/55 px-2.5 text-sm font-medium dark:bg-sage/25"
                x-on:click="toggle(genre.id)" x-bind:aria-label="'Remove ' + genre.name">
                <span class="truncate" x-text="genre.name"></span>
                <x-ui.icon name="close" class="size-4" />
            </button>
        </template>
        <input id="genre-name" type="text" autocomplete="off" wire:model="genreSearch" maxlength="100"
            x-ref="search" placeholder="{{ __('Search or add a genre') }}" class="min-h-8 min-w-0 flex-[1_1_10rem] bg-transparent outline-none placeholder:text-muted"
            role="combobox" aria-controls="genre-options" aria-autocomplete="list" x-bind:aria-expanded="open"
            x-bind:aria-activedescendant="open && (matches[active] || canCreate) ? 'genre-choice-'+active : null"
            x-on:focus="open = true" x-on:click="open = true" x-on:input="open = true; active = 0"
            x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
            x-on:keydown.enter.prevent="if (!$event.isComposing) choose()">
    </div>

    <div x-cloak x-show="open" id="genre-options" role="listbox" aria-label="{{ __('Available genres') }}"
        class="absolute inset-x-0 z-20 mt-1 max-h-52 overflow-y-auto rounded-control border border-line bg-surface p-1 shadow-card">
        <div role="presentation" x-on:mousedown.prevent>
            <template x-for="(option, index) in matches" x-bind:key="option.id">
                <div role="option" x-bind:id="'genre-choice-'+index" x-bind:aria-selected="index === active"
                    class="cursor-pointer rounded-control px-3 py-2.5 [overflow-wrap:anywhere] aria-selected:bg-primary/10"
                    x-text="option.name" x-on:mouseenter="active = index" x-on:click="toggle(option.id)"></div>
            </template>
            <div role="option" x-show="canCreate" x-bind:id="'genre-choice-'+matches.length"
                x-bind:aria-selected="active === matches.length" x-on:mouseenter="active = matches.length" x-on:click="create()"
                class="flex cursor-pointer items-center gap-2 rounded-control px-3 py-2.5 font-semibold text-primary aria-selected:bg-primary/10">
                <x-ui.icon name="plus" class="size-4" /> {{ __('Create genre') }}
                <span class="truncate" x-text="$wire.genreSearch.trim()"></span>
            </div>
        </div>
        <p x-show="!matches.length && !canCreate" class="px-3 py-2 text-sm text-muted">{{ __('Type a new genre name to add it.') }}</p>
    </div>
    @foreach (['genreSearch', 'genreIds', 'genreIds.*'] as $key)
        @error($key) <p role="alert" class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
    @endforeach
</div>
