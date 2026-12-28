<nav aria-label="{{ __('Mobile navigation') }}" class="workspace-mobile-nav fixed inset-x-0 bottom-0 z-30 border-t border-line bg-canvas lg:hidden">
    <div class="mx-auto flex max-w-md justify-evenly gap-4">
        <x-workspace.nav-item route="dashboard" icon="home" :label="__('Overview')" :active="request()->routeIs('dashboard')" mobile />
        <x-workspace.account-menu mobile more />
    </div>
</nav>
