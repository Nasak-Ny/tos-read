<nav aria-label="{{ __('Mobile navigation') }}" class="workspace-mobile-nav fixed inset-x-0 bottom-0 z-30 border-t border-line bg-canvas lg:hidden">
    <div class="mx-auto flex max-w-md justify-evenly gap-1 [&_.workspace-mobile-link]:min-w-0 [&_.workspace-mobile-link]:px-2">
        <x-workspace.nav-item route="dashboard" icon="home" :label="__('Overview')" :active="request()->routeIs('dashboard')" mobile />
        <x-workspace.nav-item route="library" icon="book-open" :label="__('Library')" :active="request()->routeIs('library', 'library.*')" mobile />
        <x-workspace.account-menu mobile more />
    </div>
</nav>
