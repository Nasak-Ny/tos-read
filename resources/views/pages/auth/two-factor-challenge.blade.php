<x-layouts::auth :title="__('Two-factor authentication')">
    @php($useRecoveryCode = $errors->has('recovery_code'))

    <div class="grid gap-6" x-data="{
        useRecoveryCode: @js($useRecoveryCode),
        switchCode() {
            this.useRecoveryCode = !this.useRecoveryCode;
            this.$nextTick(() => {
                const field = this.useRecoveryCode ? 'recovery_code' : 'code';
                this.$root.querySelector('input[name=' + field + ']').focus();
            });
        },
    }">
        <x-auth-header :title="__('Two-factor authentication')" :description="__('Use your authenticator app or an emergency recovery code to continue.')" />

        <x-auth-form :action="route('two-factor.login.store')" :submit-label="__('Continue')" :loading-label="__('Verifying…')">
            <div x-bind:hidden="useRecoveryCode" @if ($useRecoveryCode) hidden @endif>
                <x-ui.input name="code" :label="__('Authentication code')" inputmode="numeric" autocomplete="one-time-code"
                    pattern="[0-9]{6}" maxlength="6" :description="__('Enter the six-digit code from your authenticator app.')"
                    :required="! $useRecoveryCode" :disabled="$useRecoveryCode"
                    x-bind:disabled="useRecoveryCode" x-bind:required="!useRecoveryCode" />
            </div>

            <div x-bind:hidden="!useRecoveryCode" @unless ($useRecoveryCode) hidden @endunless>
                <x-ui.input name="recovery_code" :label="__('Recovery code')" autocomplete="off" spellcheck="false"
                    :description="__('Enter one of the recovery codes you saved when setting up two-factor authentication.')"
                    :required="$useRecoveryCode" :disabled="! $useRecoveryCode"
                    x-bind:disabled="!useRecoveryCode" x-bind:required="useRecoveryCode" />
            </div>
        </x-auth-form>

        <x-ui.button variant="ghost" class="justify-self-center" x-on:click="switchCode()" x-cloak>
            <span x-show="!useRecoveryCode">{{ __('Use a recovery code') }}</span>
            <span x-show="useRecoveryCode">{{ __('Use an authentication code') }}</span>
        </x-ui.button>
    </div>
</x-layouts::auth>
