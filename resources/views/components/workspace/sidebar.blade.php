<aside id="workspace-sidebar" class="workspace-sidebar" aria-label="{{ __('Sidebar') }}">
    <a href="{{ route('home') }}" class="ui-focus mx-3 flex min-h-20 items-center justify-center rounded-control xl:min-h-24" aria-label="{{ __(':brand home', ['brand' => config('app.name')]) }}">
        <x-brand.logo appearance="dark" class="workspace-label w-[72%] max-w-44" />
        <x-brand.mark class="workspace-mark size-10" />
    </a>

    <nav aria-label="{{ __('Main navigation') }}" class="mt-3 flex-1">
        <x-workspace.nav-item route="dashboard" icon="home" :label="__('Overview')" :active="request()->routeIs('dashboard')" />
        <x-workspace.nav-item route="library" icon="book-open" :label="__('My Library')" :active="request()->routeIs('library', 'library.*')" />
    </nav>

    <div class="space-y-2 border-t border-paper/30 pt-3">
        <x-workspace.nav-item route="profile.edit" icon="settings" :label="__('Settings')" :active="request()->is('settings/*')" />
        <x-workspace.account-menu />
    </div>
</aside>
