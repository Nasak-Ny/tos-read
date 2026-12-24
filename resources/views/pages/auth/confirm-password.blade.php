<x-layouts::auth :title="__('Confirm password')">
    <x-auth-header :title="__('Confirm your password.')" :description="__('For your security, confirm your password before continuing.')" />

    <x-auth-session-status :status="session('status')" />

    <x-auth-form :action="route('password.confirm.store')" :submit-label="__('Confirm')" :loading-label="__('Confirming…')" submit-test="confirm-password-button">
        <x-ui.input name="password" :label="__('Password')" type="password" required autocomplete="current-password" revealable />
    </x-auth-form>

    <x-passkey-verify
        options-route="passkey.confirm-options"
        submit-route="passkey.confirm"
        :label="__('Confirm with passkey')"
        :loading-label="__('Confirming…')"
    />
</x-layouts::auth>
