<nav aria-label="{{ __('Settings') }}">
    <ul class="flex flex-wrap gap-1 border-b border-line pb-3 lg:grid lg:gap-2 lg:border-0">
        @foreach (['profile.edit' => [__('Profile'), 'user'], 'security.edit' => [__('Security'), 'shield'], 'appearance.edit' => [__('Appearance'), 'sun']] as $route => [$label, $icon])
            <li class="min-w-0 flex-1" wire:key="settings-{{ $route }}">
                <a href="{{ route($route) }}" wire:navigate @if (request()->routeIs($route)) aria-current="page" @endif
                    class="ui-focus flex min-h-12 flex-col items-center justify-center gap-1 rounded-control px-1 text-xs font-semibold text-muted hover:bg-primary/5 aria-[current=page]:bg-primary/10 aria-[current=page]:text-primary sm:flex-row sm:gap-3 sm:px-4 sm:text-sm lg:justify-start">
                    <x-ui.icon :name="$icon" class="size-5" />
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
