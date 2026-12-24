@props(['accountUrl', 'signedIn'])

<header class="landing-nav" data-landing-nav>
    <a href="{{ route('home') }}" class="ui-focus rounded-control">
        <x-brand.logo class="w-28 lg:w-36" />
    </a>

    <nav aria-label="Main navigation" class="hidden items-center gap-8 text-sm font-medium md:flex lg:gap-10">
        <a href="#features" class="landing-nav-link">Features</a>
        <a href="#how-it-works" class="landing-nav-link">How it works</a>
    </nav>

    <div class="flex items-center gap-3 md:gap-5">
        <div class="hidden items-center gap-5 text-sm font-medium md:flex">
            @unless ($signedIn)
                <a href="{{ route('login') }}" class="landing-nav-link">Log in</a>
            @endunless
            <a href="{{ $accountUrl }}" class="landing-button">{{ $signedIn ? 'Dashboard' : 'Get started' }}</a>
        </div>

        <div class="landing-theme" data-landing-theme hidden>
            <x-ui.icon name="sun" class="pointer-events-none absolute size-5 dark:hidden" />
            <x-ui.icon name="moon" class="pointer-events-none absolute hidden size-5 dark:block" />
            <select aria-label="Color theme" class="ui-focus h-11 w-11 cursor-pointer appearance-none rounded-control bg-transparent text-transparent">
                <option value="system">System</option>
                <option value="light">Light</option>
                <option value="dark">Dark</option>
            </select>
        </div>

        <details class="relative md:hidden" x-data @keydown.escape="$el.open = false; $el.querySelector('summary').focus()" @click.outside="$el.open = false">
            <summary class="landing-menu-toggle ui-focus">
                <x-ui.icon name="menu" class="size-5" />
                <span class="sr-only">Menu</span>
            </summary>

            <nav aria-label="Mobile navigation" class="landing-menu" @click="if ($event.target.closest('a')) $el.closest('details').open = false">
                <a href="#features" class="landing-nav-link">Features</a>
                <a href="#how-it-works" class="landing-nav-link">How it works</a>
                @unless ($signedIn)
                    <a href="{{ route('login') }}" class="landing-nav-link">Log in</a>
                @endunless
                <a href="{{ $accountUrl }}" class="landing-button w-full">{{ $signedIn ? 'Dashboard' : 'Get started' }}</a>
            </nav>
        </details>
    </div>
</header>
