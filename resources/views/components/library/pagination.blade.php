@props(['books'])

<nav aria-label="{{ __('Library pages') }}" class="mt-10 flex flex-wrap items-center justify-center gap-3 border-t border-line pt-5 text-sm sm:gap-6">
    <x-ui.button variant="secondary" wire:click="previousPage" :disabled="$books->onFirstPage()"
        x-on:click="document.getElementById('workspace-main').scrollIntoView()">
        {{ __('Previous') }}
    </x-ui.button>
    <span aria-live="polite" class="tabular-nums">
        {{ __(':current of :last', ['current' => $books->currentPage(), 'last' => $books->lastPage()]) }}
    </span>
    <x-ui.button variant="secondary" wire:click="nextPage" :disabled="! $books->hasMorePages()"
        x-on:click="document.getElementById('workspace-main').scrollIntoView()">
        {{ __('Next') }}
    </x-ui.button>
</nav>
