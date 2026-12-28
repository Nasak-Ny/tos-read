<header class="relative z-20 mb-6 flex min-h-16 items-center justify-between gap-2 border-b border-line py-2 md:mb-8">
    <a href="{{ route('home') }}" class="ui-focus inline-flex items-center rounded-control lg:hidden" aria-label="{{ __(':brand home', ['brand' => config('app.name')]) }}">
        <x-brand.logo class="w-28 sm:w-36" />
    </a>

    <div class="hidden min-w-0 items-center gap-4 lg:flex">
        <button type="button" x-on:click="toggleSidebar()" aria-controls="workspace-sidebar"
            x-bind:aria-expanded="!collapsed" x-bind:aria-label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            x-bind:title="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
            class="ui-focus grid size-11 shrink-0 place-items-center rounded-control text-primary hover:bg-primary/10">
            <x-ui.icon name="panel-left" class="size-5" />
        </button>
        <x-workspace.breadcrumbs />
    </div>

    <div class="flex items-center gap-3">
        <x-ui.appearance-options compact class="hidden lg:flex" />
        <div class="lg:hidden">
            <x-ui.theme-picker />
        </div>
        <x-workspace.account-menu mobile />
    </div>
</header>
