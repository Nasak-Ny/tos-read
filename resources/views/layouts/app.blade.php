<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title ?? __('Overview')])
        @livewireStyles
    </head>
    <body class="workspace min-h-svh bg-canvas text-foreground antialiased">
        <a href="#workspace-main" class="ui-focus sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-50 focus:bg-surface focus:p-3">{{ __('Skip to content') }}</a>

        <div class="workspace-shell" x-data="{
            reader: { name: {{ Js::from(auth()->user()->name) }}, email: {{ Js::from(auth()->user()->email) }}, initials: {{ Js::from(auth()->user()->initials()) }} },
            collapsed: false,
            init() {
                try { this.collapsed = localStorage.getItem('sidebar.collapsed') === 'true' } catch {}
            },
            toggleSidebar() {
                this.collapsed = !this.collapsed;
                try { localStorage.setItem('sidebar.collapsed', this.collapsed) } catch {}
            },
        }" x-bind:class="{ 'is-compact': collapsed }" x-on:profile-updated.window="reader = $event.detail">
            <x-workspace.sidebar />

            <div class="workspace-page">
                <x-workspace.header />

                <main id="workspace-main" tabindex="-1" class="min-w-0">
                    {{ $slot }}
                </main>
            </div>

            <x-workspace.mobile-navigation />
        </div>

        <x-ui.notification />
        @livewireScripts
    </body>
</html>
