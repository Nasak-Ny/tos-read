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

        <details class="landing-theme" data-landing-theme hidden x-data x-init="$el.hidden = false"
            @click="if ($event.detail > 0 && $event.target.matches('input')) { $el.open = false; $el.querySelector('summary').focus({ preventScroll: true }) }"
            @click.outside="$el.open = false"
            @keydown.escape.stop="if ($el.open) { $el.open = false; $el.querySelector('summary').focus() }"
            @focusout="if ($event.relatedTarget && ! $el.contains($event.relatedTarget)) $el.open = false">
            <summary class="landing-theme-trigger ui-focus" aria-label="Color theme" x-bind:aria-label="'Color theme (' + $store.appearance.preference + ')'">
                <x-ui.icon name="sun" class="size-5 dark:hidden" />
                <x-ui.icon name="moon" class="hidden size-5 dark:block" />
            </summary>

            <fieldset class="landing-theme-panel">
                <legend class="sr-only">Color theme</legend>

                @foreach (['system' => 'monitor', 'light' => 'sun', 'dark' => 'moon'] as $theme => $icon)
                    <label class="block cursor-pointer">
                        <input type="radio" name="landing-theme" value="{{ $theme }}" class="peer sr-only" x-model="$store.appearance.preference">
                        <span class="landing-theme-option peer-checked:bg-primary/10 peer-checked:text-primary peer-focus-visible:outline-2 peer-focus-visible:-outline-offset-2 peer-focus-visible:outline-primary">
                            <x-ui.icon :name="$icon" class="size-4" />
                            <span class="flex-1">{{ ucfirst($theme) }}</span>
                            <x-ui.icon name="check" class="landing-theme-check size-4" />
                        </span>
                    </label>
                @endforeach
            </fieldset>
        </details>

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
