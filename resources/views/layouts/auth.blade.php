@props(['title', 'editorialHeading' => __('Welcome to your next chapter.')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
        @livewireStyles
    </head>
    <body class="min-h-svh bg-canvas text-foreground antialiased motion-safe:transition-colors motion-safe:duration-200">
        <div class="min-h-svh md:grid md:grid-cols-[minmax(0,38fr)_minmax(0,62fr)] lg:grid-cols-[minmax(0,45fr)_minmax(0,55fr)]">
            <aside class="auth-editorial relative hidden min-w-0 flex-col gap-8 bg-forest p-6 text-paper md:flex lg:p-10 xl:p-12">
                <a href="{{ route('home') }}" class="ui-focus self-start rounded-control focus-visible:outline-honey" aria-label="{{ __('Tos Read home') }}">
                    <x-brand.logo appearance="dark" class="block w-36 xl:w-40" />
                </a>

                <div class="auth-illustration mx-auto flex w-full max-w-[32rem] flex-1 flex-col items-center justify-center gap-8 pb-8 text-center xl:gap-10">
                    <p class="max-w-[11ch] font-editorial text-[clamp(3.25rem,5.2vw,6rem)] leading-[0.96] tracking-tight text-balance">
                        {{ $editorialHeading }}
                    </p>

                    <img src="{{ asset('images/landing/book-stack.webp') }}" alt="" width="1536" height="1024"
                        class="h-auto w-full max-w-[28rem] drop-shadow-[0_24px_24px_rgb(0_0_0/0.28)]" decoding="async">
                </div>
            </aside>

            <div class="relative flex min-w-0 flex-col">
                <header class="z-10 flex items-center justify-between gap-4 px-5 py-4 sm:px-8 md:absolute md:inset-x-0 md:top-0 md:justify-end md:p-6 lg:p-8">
                    <a href="{{ route('home') }}" class="ui-focus rounded-control md:hidden" aria-label="{{ __('Tos Read home') }}">
                        <x-brand.logo class="block w-28 sm:w-32" />
                    </a>

                    <x-ui.theme-picker />
                </header>

                <main class="flex flex-1 flex-col items-center justify-center px-5 pt-10 pb-12 sm:px-10 sm:pt-14 sm:pb-16 md:py-20 lg:py-24" aria-labelledby="auth-heading">
                    <div class="auth-content flex w-full max-w-[27rem] flex-col gap-6">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @livewireScripts
    </body>
</html>
