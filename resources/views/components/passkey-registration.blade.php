@assets
@vite('resources/js/passkeys.js')
@endassets

<div
    x-data="{
        supported: false,
        showForm: false,
        name: '',
        loading: false,
        error: null,
        updateSupport() {
            this.supported = Boolean(window.Passkeys?.isSupported());
        },
        getDefaultPasskeyName() {
            const ua = navigator.userAgent;

            const browser = [
                { pattern: /Edg|Edge/, name: 'Edge' },
                { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
                { pattern: /Firefox|FxiOS/, name: 'Firefox' },
                { pattern: /Chrome|CriOS/, name: 'Chrome' },
                { pattern: /Safari/, name: 'Safari' },
            ].find(({ pattern }) => pattern.test(ua))?.name;

            const os = [
                { pattern: /iPhone/, name: 'iPhone' },
                { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
                { pattern: /Android/, name: 'Android' },
                { pattern: /Mac/, name: 'Mac' },
                { pattern: /Windows/, name: 'Windows' },
            ].find(({ pattern }) => pattern.test(ua))?.name;

            return [browser, os].filter(Boolean).join(' on ') || '';
        },
        init() {
            this.name = this.getDefaultPasskeyName();
            this.updateSupport();
        },
        async register() {
            if (this.loading || !this.name.trim()) return;

            this.loading = true;
            this.error = null;

            try {
                await window.Passkeys.register({ name: this.name });
                this.name = '';
                this.showForm = false;
                await $wire.loadPasskeys();
                this.$dispatch('notify', { message: 'Passkey added.' });
                this.$nextTick(() => requestAnimationFrame(() => this.$refs.add?.focus()));
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
        cancel() {
            this.showForm = false;
            this.name = '';
            this.error = null;
            this.$nextTick(() => requestAnimationFrame(() => this.$refs.add?.focus()));
        },
    }"
    x-on:passkeys:ready.window="updateSupport()"
>
    <p x-cloak x-show="!supported" class="settings-copy">{{ __('Passkeys are not supported in this browser.') }}</p>

    <div x-cloak x-show="supported && !showForm">
        <x-ui.button variant="secondary" x-ref="add" x-on:click="showForm = true; $nextTick(() => requestAnimationFrame(() => $refs.passkeyName.focus()))">
            <x-ui.icon name="plus" class="size-4" /> {{ __('Add passkey') }}
        </x-ui.button>
    </div>

    <form x-cloak x-show="supported && showForm" x-on:submit.prevent="register()" x-on:keydown.escape.stop="if (!loading) cancel()" class="settings-form">
        <x-ui.input id="new-passkey" x-ref="passkeyName" x-model="name" :label="__('Passkey name')" autocomplete="off"
            :description="__('Use a name you’ll recognize, like your phone or laptop.')" required maxlength="255" />
        <p role="alert" x-show="error" x-text="error" class="text-sm text-danger"></p>

        <div class="flex flex-wrap gap-2">
            <x-ui.button type="submit" x-bind:disabled="loading || !name.trim()" x-bind:aria-busy="loading">
                <span x-show="!loading">{{ __('Register passkey') }}</span>
                <span x-show="loading">{{ __('Registering…') }}</span>
            </x-ui.button>
            <x-ui.button variant="ghost" x-on:click="cancel()" x-bind:disabled="loading">{{ __('Cancel') }}</x-ui.button>
        </div>
    </form>
</div>
