<div class="min-w-0">
    <x-workspace.page-heading>{{ __('Settings') }}</x-workspace.page-heading>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(10rem,14rem)_minmax(0,1fr)] xl:gap-12">
        <div class="lg:sticky lg:top-6">
            <x-settings.navigation />
        </div>

        <div class="grid min-w-0 max-w-3xl gap-5">
            {{ $slot }}
        </div>
    </div>
</div>
