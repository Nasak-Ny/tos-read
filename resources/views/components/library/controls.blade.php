@props(['genres', 'statuses', 'status'])

<div class="library-tabs grid grid-cols-3 border-b border-line sm:flex" role="group" aria-label="{{ __('Reading status') }}">
    <button type="button" wire:click="$set('status', '')" aria-pressed="{{ $status === '' ? 'true' : 'false' }}" class="ui-focus">
        {{ __('All Books') }}
    </button>
    @foreach ($statuses as $option)
        <button type="button" wire:key="status-{{ $option->value }}" wire:click="$set('status', '{{ $option->value }}')"
            aria-pressed="{{ $status === $option->value ? 'true' : 'false' }}" class="ui-focus">
            {{ __($option->label()) }}
        </button>
    @endforeach
</div>

<div class="library-tools my-5 grid min-w-0 items-center gap-3 sm:mb-8 lg:gap-4" role="group" aria-label="{{ __('Library controls') }}">
    <div class="library-search relative min-w-0">
        <x-ui.icon name="search" class="pointer-events-none absolute start-3 top-3 size-5 text-muted" />
        <x-ui.input type="search" enterkeyhint="search" title="{{ __('Search by title, author, edition or ISBN') }}" wire:model.live.debounce.300ms="search" maxlength="255" class="ps-10"
            aria-label="{{ __('Search by title, author, edition or ISBN') }}" placeholder="{{ __('Search books…') }}" />
    </div>

    <div class="library-genre min-w-0">
        <x-ui.select wire:model.live="genre" aria-label="{{ __('Filter by genre') }}">
            <option value="">{{ __('All genres') }}</option>
            @foreach ($genres as $genre)
                <option wire:key="genre-{{ $genre->id }}" value="{{ $genre->id }}">{{ $genre->name }}</option>
            @endforeach
        </x-ui.select>
    </div>

    <label class="library-favorites flex min-h-11 cursor-pointer items-center justify-center gap-2 text-sm font-medium sm:text-base">
        <x-ui.icon name="heart" class="size-5" />
        {{ __('Favorites only') }}
        <input type="checkbox" class="ui-focus size-4 accent-primary" wire:model.live="favorites">
    </label>

    <div class="library-sort min-w-0">
        <x-ui.select wire:model.live="sort" aria-label="{{ __('Sort books') }}">
            <option value="added">{{ __('Recently added') }}</option>
            <option value="updated">{{ __('Recently updated') }}</option>
            <option value="title">{{ __('Title') }}</option>
            <option value="author">{{ __('Author') }}</option>
            <option value="rating">{{ __('Rating') }}</option>
        </x-ui.select>
    </div>

    <div role="group" aria-label="{{ __('Library view') }}" class="library-views flex justify-self-end rounded-control border border-line">
        @foreach (['grid' => __('Grid view'), 'list' => __('List view')] as $mode => $label)
            <button type="button" x-on:click="setView('{{ $mode }}')" aria-label="{{ $label }}" title="{{ $label }}"
                x-bind:aria-pressed="{{ $mode === 'list' ? 'list' : '!list' }}"
                class="ui-focus grid h-11 w-11 place-items-center rounded-[9px] text-primary hover:bg-primary/10 aria-pressed:bg-primary aria-pressed:text-on-primary">
                <x-ui.icon :name="$mode" class="size-5" />
            </button>
        @endforeach
    </div>
</div>
