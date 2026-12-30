<x-layouts::app :title="__('Overview')">
    <x-workspace.page-heading>
        {{ __('Welcome back, :name.', ['name' => Str::before(trim(auth()->user()->name), ' ')]) }}

        <x-slot:actions>
            <a href="{{ route('library.create') }}" wire:navigate class="ui-focus inline-flex min-h-11 items-center gap-2 rounded-control bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary/90 sm:px-6">
                <x-ui.icon name="plus" class="size-5" />
                {{ __('Add a book') }}
            </a>
        </x-slot:actions>
    </x-workspace.page-heading>

    <dl class="workspace-stats grid grid-cols-2 overflow-hidden rounded-control border border-line dark:bg-surface md:grid-cols-4" aria-label="{{ __('Reading overview') }}">
        <x-workspace.stat :label="__('Currently reading')" :value="0" />
        <x-workspace.stat :label="__('Books completed')" :value="0" />
        <x-workspace.stat :label="__('Notes saved')" :value="0" />
        <x-workspace.stat :label="__('Words saved')" :value="0" />
    </dl>

    <div class="mt-7 grid gap-7 sm:mt-9 xl:grid-cols-[minmax(0,2fr)_minmax(18rem,1fr)] xl:gap-8">
        <section class="min-w-0" aria-labelledby="reading-title">
            <h2 id="reading-title" class="flex items-center gap-5 font-editorial text-[clamp(2rem,2.8vw,2.75rem)] leading-tight tracking-tight after:mt-2 after:h-px after:flex-1 after:bg-line">
                {{ __('Continue reading') }}
            </h2>

            <x-ui.empty-state illustration="images/landing/book-stack.webp"
                :heading="__('Your library starts here.')"
                :description="__('Add your first book to begin tracking your reading.')" />
        </section>

        <div class="grid min-w-0 content-start gap-5 md:grid-cols-2 xl:grid-cols-1 xl:gap-7 xl:pt-7">
            <x-workspace.recent-panel :title="__('Recent notes')" :message="__('No notes yet.')" icon="notebook" />
            <x-workspace.recent-panel :title="__('Recent vocabulary')" :message="__('No words saved yet.')" icon="book-open" />
        </div>
    </div>
</x-layouts::app>
