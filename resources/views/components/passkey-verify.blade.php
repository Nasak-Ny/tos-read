@props([
    'optionsRoute' => 'passkey.login-options',
    'submitRoute' => 'passkey.login',
    'label' => __('Sign in with a passkey'),
    'loadingLabel' => __('Authenticating…'),
])

@if (Route::has($optionsRoute) && Route::has($submitRoute))
    @assets
        @vite('resources/js/passkeys.js')
    @endassets

    <div
        x-cloak
        x-show="supported"
        class="grid gap-4"
        x-data="{
            supported: false,
            loading: false,
            error: null,
            updateSupport() {
                this.supported = Boolean(window.Passkeys?.isSupported());
            },
            async verify() {
                this.loading = true;
                this.error = null;

                try {
                    const response = await window.Passkeys.verify({
                        routes: {
                            options: @js(route($optionsRoute)),
                            submit: @js(route($submitRoute)),
                        },
                    });
                    window.location.assign(response.redirect || @js(route('home')));
                } catch (error) {
                    if (error.constructor?.name !== 'UserCancelledError') {
                        this.error = error.message;
                    }
                } finally {
                    this.loading = false;
                }
            },
        }"
        x-init="updateSupport()"
        x-on:passkeys:ready.window="updateSupport()"
    >
        <div class="flex items-center gap-4 text-xs font-medium text-muted">
            <span class="h-px flex-1 bg-line" aria-hidden="true"></span>
            <span>{{ __('Or') }}</span>
            <span class="h-px flex-1 bg-line" aria-hidden="true"></span>
        </div>

        <x-ui.button variant="secondary" class="w-full" x-on:click="verify()" x-bind:disabled="loading" x-bind:aria-busy="loading">
            <x-ui.icon name="fingerprint" class="size-4" x-show="!loading" />
            <span x-show="!loading">{{ $label }}</span>
            <x-ui.icon name="loader" class="size-4 motion-safe:animate-spin" x-show="loading" />
            <span x-show="loading">{{ $loadingLabel }}</span>
        </x-ui.button>

        <p x-show="error" x-text="error" class="auth-feedback text-sm font-medium text-danger" role="alert"></p>
    </div>
@endif
