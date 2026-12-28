<nav aria-label="{{ __('Breadcrumbs') }}">
    <ol class="flex items-center gap-3 text-sm font-medium">
        <li>
            <a class="ui-focus grid min-h-11 place-items-center rounded-control hover:text-primary" href="{{ route('dashboard') }}" wire:navigate aria-label="{{ __('Overview') }}">
                <x-ui.icon name="home" class="size-5" />
            </a>
        </li>
        <li aria-hidden="true"><x-ui.icon name="chevron-right" class="size-4 text-muted" /></li>
        <li aria-current="page">{{ request()->is('settings/*') ? __('Settings') : __('Overview') }}</li>
    </ol>
</nav>
