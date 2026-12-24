@php
    $reader = auth()->user();
    $team = $reader?->currentTeam ?? $reader?->personalTeam();
    $accountUrl = match (true) {
        $team !== null => route('dashboard', ['current_team' => $team->slug]),
        $reader !== null => route('teams.index'),
        default => route('register'),
    };
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => 'Read more. Remember more.'])
        <meta name="description" content="Tos Read is a personal reading journal for your books, notes, and English–Khmer vocabulary.">
        @vite(['resources/css/landing.css', 'resources/js/landing.js'])
    </head>
    <body class="landing-page bg-canvas font-sans text-foreground antialiased" data-landing>
        <a href="#main-content" class="landing-skip-link ui-focus">Skip to content</a>

        <div class="landing-opening">
            <x-landing.navigation :$accountUrl :signed-in="$reader !== null" />

            <main id="main-content" tabindex="-1">
                <section class="landing-hero landing-shell" aria-labelledby="hero-title" data-landing-hero>
                    <div class="landing-hero-copy">
                        <h1 id="hero-title" class="landing-hero-title">
                            <span class="block" data-hero-line>Read more.</span>
                            <span class="block" data-hero-line>Remember more.</span>
                        </h1>
                        <p class="landing-hero-subtitle" data-hero-copy>A home for your books, notes, and new words.</p>
                        <div data-hero-copy>
                            <a href="{{ $accountUrl }}" class="landing-button landing-button-large">{{ $reader ? 'Open dashboard' : 'Start reading' }}</a>
                        </div>
                    </div>

                    <div class="landing-hero-art">
                        <div data-hero-book-drift>
                            <img src="{{ asset('images/landing/hero-book.webp') }}" alt="" width="1536" height="1024" fetchpriority="high" class="landing-hero-image" data-hero-book>
                        </div>

                        <x-landing.hero-book-prototype />

                        <div class="landing-hero-highlight" data-hero-highlight-drift>
                            <x-landing.demo-card icon="pencil" heading="Saved highlight" class="landing-paper-card" data-hero-highlight>
                                <p class="mt-1 font-editorial"><mark>A smaller, kinder habit builds a deeper understanding.</mark></p>
                            </x-landing.demo-card>
                        </div>

                        <div class="landing-hero-word" data-hero-word-drift>
                            <x-landing.demo-card icon="book-open" heading="Vocabulary" class="landing-paper-card" data-hero-word>
                                <p class="mt-1">Curiosity <span aria-hidden="true">—</span> <span lang="km">ការចង់ដឹងចង់ឃើញ</span></p>
                            </x-landing.demo-card>
                        </div>
                    </div>
                </section>

                <section id="features" class="landing-library" aria-labelledby="library-title" data-landing-library>
                    <div class="landing-shell landing-section">
                        <h2 id="library-title" class="landing-heading">Your library, your way.</h2>
                        <ul class="landing-books" aria-label="Illustrative book covers">
                            <x-landing.book cover="grow.webp" title="Grow" color="var(--color-forest)" />
                            <x-landing.book cover="wonder.webp" title="Wonder" color="var(--color-honey)" />
                            <x-landing.book cover="reflect.webp" title="Reflect" color="var(--color-paper)" />
                            <x-landing.book cover="imagine.webp" title="Imagine" color="var(--color-sage)" />
                            <x-landing.book cover="discover.webp" title="Discover" color="var(--color-ink)" />
                        </ul>
                    </div>
                </section>

                <section id="how-it-works" class="landing-notes" aria-labelledby="notes-title" data-landing-notes>
                    <div class="landing-shell landing-section landing-notes-grid">
                        <div class="landing-section-copy">
                            <h2 id="notes-title" class="landing-heading"><span class="block">Keep what</span> matters.</h2>
                            <p>Save highlights and notes, so key ideas and insights stay with you long after you close the book.</p>
                        </div>

                        <figure class="landing-reading-paper" data-notes-paper>
                            <img src="{{ asset('images/landing/reading-paper.webp') }}" alt="" width="1024" height="1536" loading="lazy" decoding="async">
                            <div class="landing-page-content">
                                <div class="landing-page-lines" aria-hidden="true"></div>
                                <blockquote class="landing-passage">
                                    <span class="landing-highlight-fill" data-notes-highlight aria-hidden="true"></span>
                                    <span class="relative">Reading becomes meaningful when we apply what we learn.</span>
                                </blockquote>
                                <div class="landing-page-lines" aria-hidden="true"></div>
                            </div>
                        </figure>

                        <div class="landing-note-cards">
                            <x-landing.demo-card icon="pencil" heading="Saved highlight" data-notes-saved>
                                <p>Reading becomes meaningful when we apply what we learn.</p>
                            </x-landing.demo-card>
                            <x-landing.demo-card icon="file-text" heading="Personal reflection" data-notes-reflection>
                                <p>I’ll choose one idea from each chapter and try it this week.</p>
                            </x-landing.demo-card>
                        </div>
                    </div>
                </section>

                <section class="landing-vocabulary" aria-labelledby="vocabulary-title" data-landing-vocabulary>
                    <div class="landing-shell landing-section landing-vocabulary-grid">
                        <div class="landing-section-copy">
                            <h2 id="vocabulary-title" class="landing-heading"><span class="block">Every new word</span> is a discovery.</h2>
                            <p>Build your personal English–Khmer vocabulary as you read, with clear meanings you can revisit anytime.</p>
                        </div>

                        <figure class="landing-translation">
                            <figcaption class="landing-translation-caption">Translation preview</figcaption>
                            <div class="landing-translation-fields">
                                <dl class="landing-translation-grid">
                                    <div data-word-source>
                                        <dt>English</dt>
                                        <dd>Curiosity</dd>
                                    </div>
                                    <div data-word-target>
                                        <dt>Khmer</dt>
                                        <dd lang="km">ការចង់ដឹងចង់ឃើញ</dd>
                                    </div>
                                </dl>
                                <div class="landing-translation-arrow" aria-hidden="true" data-word-arrow>
                                    <x-ui.icon name="arrow-right" class="size-6" />
                                </div>
                            </div>
                            <x-landing.demo-card icon="bookmark" heading="Saved vocabulary" class="landing-saved-word" data-word-saved>
                                <p>Curiosity <span aria-hidden="true">—</span> <span lang="km">ការចង់ដឹងចង់ឃើញ</span></p>
                            </x-landing.demo-card>
                        </figure>
                    </div>
                </section>

                <section class="landing-closing" aria-labelledby="closing-title" data-landing-closing>
                    <div class="landing-shell landing-section landing-closing-grid">
                        <div class="landing-section-copy" data-closing-copy>
                            <h2 id="closing-title" class="landing-heading"><span class="block">Make every</span> page count.</h2>
                            <p>A personal space to read, reflect, and grow your vocabulary.</p>
                            <a href="{{ $accountUrl }}" class="landing-button landing-button-large landing-button-honey">{{ $reader ? 'Open dashboard' : 'Create your account' }}</a>
                        </div>

                        <div class="landing-stack" data-closing-drift>
                            <img src="{{ asset('images/landing/book-stack.webp') }}" alt="" width="1536" height="1024" loading="lazy" decoding="async" data-closing-stack>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <footer class="landing-shell landing-footer">
            <a href="{{ route('home') }}" class="ui-focus rounded-control">
                <x-brand.logo class="w-28 lg:w-32" />
            </a>
            <nav aria-label="Footer navigation" class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium">
                <a href="#features" class="landing-nav-link">Features</a>
                <a href="#how-it-works" class="landing-nav-link">How it works</a>
            </nav>
        </footer>

        @livewireScripts
    </body>
</html>
