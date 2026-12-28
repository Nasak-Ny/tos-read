<!DOCTYPE html>
<html lang="en">
    <head>
        @include('partials.head', ['title' => 'Design system'])
    </head>
    <body class="min-h-screen bg-canvas font-sans text-foreground antialiased">
        <a href="#showcase" class="ui-focus sr-only focus:not-sr-only focus:absolute focus:inset-s-4 focus:top-4 focus:z-10 focus:rounded-control focus:bg-surface focus:p-3">Skip to components</a>

        <header class="border-b border-line">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <x-brand.logo class="w-32" />

                <x-ui.appearance-options class="rounded-control border border-line bg-surface p-1" />
            </div>
        </header>

        <main id="showcase" tabindex="-1" class="mx-auto grid max-w-7xl gap-14 px-5 py-10 sm:gap-18 sm:px-8 sm:py-16 lg:gap-20">
            <section aria-labelledby="showcase-title" class="grid items-center gap-8 lg:grid-cols-[1.6fr_1fr]">
                <div>
                    <p class="mb-4 text-sm font-semibold uppercase tracking-widest text-primary">Tos Read Design System</p>
                    <h1 id="showcase-title" class="font-editorial text-hero tracking-tight"><span class="block">Read. Reflect.</span> Remember.</h1>
                    <p lang="km" class="mt-5 text-khmer text-muted">តោះអាន សញ្ជឹងគិត និងចងចាំ។</p>
                </div>

                <div class="grid min-h-64 place-items-center rounded-card border border-line bg-surface p-8 shadow-card sm:p-12">
                    <x-brand.logo variant="stacked" class="w-full max-w-60" />
                </div>
            </section>

            <section aria-labelledby="palette-title" class="grid gap-5">
                <h2 id="palette-title" class="font-editorial text-section tracking-tight">Color palette</h2>
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach ([
                        ['Forest', '#233E35', 'bg-forest text-paper'],
                        ['Honey', '#F5BF75', 'bg-honey text-ink'],
                        ['Paper', '#F6F1E7', 'bg-paper text-ink'],
                        ['Sage', '#A4B29A', 'bg-sage text-ink'],
                        ['Ink', '#252A27', 'bg-ink text-paper'],
                    ] as [$color, $hex, $classes])
                        <li @class(['flex min-h-24 flex-col justify-end rounded-card border border-line p-4', $classes])>
                            <span class="text-sm font-semibold">{{ $color }}</span>
                            <span class="text-xs tabular-nums">{{ $hex }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="grid gap-3 sm:grid-cols-3">
                    <div class="rounded-card border border-line bg-canvas p-4 text-sm font-medium">Background</div>
                    <div class="rounded-card border border-line bg-surface p-4 text-sm font-medium">Surface</div>
                    <div class="rounded-card border border-line bg-primary p-4 text-sm font-medium text-on-primary">Primary</div>
                </div>
            </section>

            <section aria-labelledby="type-title" class="grid gap-5">
                <h2 id="type-title" class="font-editorial text-section tracking-tight">Typography</h2>
                <x-ui.card class="grid gap-6 sm:grid-cols-2">
                    <div class="space-y-3">
                        <p class="text-xs font-semibold uppercase tracking-widest text-muted">Instrument Sans</p>
                        <p class="text-app-heading font-semibold">Application heading</p>
                        <p class="text-xl font-semibold">Card heading</p>
                        <p class="text-base leading-relaxed text-muted">Body text uses a comfortable 16-pixel size.</p>
                        <p class="text-sm font-medium">Navigation label</p>
                    </div>
                    <div class="space-y-3 sm:border-s sm:border-line sm:ps-6">
                        <p class="text-xs font-semibold uppercase tracking-widest text-muted">Kantumruy Pro</p>
                        <p lang="km" class="text-khmer">តោះអាន។ ការអានបើកទ្វារទៅកាន់ពិភពថ្មី។</p>
                        <p class="text-sm text-muted">Reading opens a door to new worlds.</p>
                    </div>
                </x-ui.card>
            </section>

            <section aria-labelledby="components-title" class="grid gap-5">
                <h2 id="components-title" class="font-editorial text-section tracking-tight">Components</h2>

                <div class="grid items-start gap-4 lg:grid-cols-2">
                    <x-ui.card class="grid gap-4">
                        <h3 class="text-xl font-semibold">Buttons</h3>
                        <div class="flex flex-wrap gap-3">
                            <x-ui.button><x-ui.icon name="plus" class="size-4" /> Primary</x-ui.button>
                            <x-ui.button variant="secondary">Secondary</x-ui.button>
                            <x-ui.button variant="ghost">Ghost</x-ui.button>
                            <x-ui.button variant="danger">Danger</x-ui.button>
                            <x-ui.button disabled>Disabled</x-ui.button>
                            <x-ui.button :loading="true" variant="secondary">Loading</x-ui.button>
                        </div>
                    </x-ui.card>

                    <x-ui.card class="grid gap-4">
                        <h3 class="text-xl font-semibold">Badges and progress</h3>
                        <div class="flex flex-wrap gap-2">
                            <x-ui.badge>Neutral</x-ui.badge>
                            <x-ui.badge variant="primary">Primary</x-ui.badge>
                            <x-ui.badge variant="honey">Honey</x-ui.badge>
                            <x-ui.badge variant="sage"><x-ui.icon name="check" class="size-3" /> Sage</x-ui.badge>
                        </div>
                        <x-ui.progress :value="65" label="Example progress" />
                    </x-ui.card>

                    <x-ui.card class="grid gap-4">
                        <h3 class="text-xl font-semibold">Forms</h3>
                        <x-ui.input name="preview_name" label="Display name" placeholder="Your name" autocomplete="off" description="This field accepts keyboard input." />
                        <x-ui.input type="email" name="preview_email" label="Email address" value="reader@" error="Enter a complete email address." />
                        <x-ui.input name="preview_disabled" label="Disabled field" disabled value="Unavailable" />
                        <x-ui.textarea name="preview_message" label="Message" placeholder="Write a short message…" />
                        <x-ui.select name="preview_selection" label="Preference">
                            <option value="">Choose an option</option>
                            <option value="first">First option</option>
                            <option value="second">Second option</option>
                        </x-ui.select>
                        <x-ui.checkbox name="preview_checkbox" label="Enable example setting" value="1" />
                    </x-ui.card>

                    <div class="grid gap-4">
                        <x-ui.empty-state heading="No items to display" description="This is how the interface looks before any content is available.">
                            <x-ui.button variant="secondary">Example action <x-ui.icon name="arrow-right" class="size-4" /></x-ui.button>
                        </x-ui.empty-state>
                        <x-ui.card class="grid gap-4" aria-busy="true" aria-label="Loading preview">
                            <h3 class="text-xl font-semibold">Skeleton</h3>
                            <div class="flex items-center gap-4">
                                <x-ui.skeleton class="size-12 shrink-0" />
                                <div class="grid flex-1 gap-2">
                                    <x-ui.skeleton class="h-4 w-1/2" />
                                    <x-ui.skeleton class="h-3 w-3/4" />
                                </div>
                                <x-brand.mark variant="square" alt="Tos Read square brand mark" class="size-12 rounded-control" />
                            </div>
                        </x-ui.card>
                    </div>
                </div>
            </section>
            <section aria-labelledby="book-preview-title" class="grid gap-6">
                <h2 id="book-preview-title" class="font-editorial text-section tracking-tight">{{ __('Book covers') }}</h2>
                <div class="grid grid-cols-2 gap-x-6 gap-y-8 md:grid-cols-3 lg:grid-cols-4">
                    <x-ui.book-card title="Grow" :cover="asset('images/landing/books/grow.webp')" :thickness="24" :progress="120" :total="240" />
                    <x-ui.book-card title="Wonder" :cover="asset('images/landing/books/wonder.webp')" color="#bd7923" :thickness="18" :progress="180" :total="300" />
                    <x-ui.book-card title="Imagine" :cover="asset('images/landing/books/imagine.webp')" color="#859377" :thickness="14" :progress="96" :total="200" />
                    <x-ui.book-card title="Cover unavailable" :thickness="12" />
                </div>
            </section>
        </main>

        @livewireScripts
    </body>
</html>
