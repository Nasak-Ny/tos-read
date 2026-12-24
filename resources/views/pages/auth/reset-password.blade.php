<x-layouts::auth :title="__('Reset password')">
    <x-auth-header :title="__('Reset your password.')" :description="__('Choose a new password for your reading journal.')" />

    <x-auth-session-status :status="session('status')" />

    <x-auth-form :action="route('password.update')" :submit-label="__('Reset password')" :loading-label="__('Resetting password…')" submit-test="reset-password-button">
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <x-ui.input name="email" :label="__('Email address')" :value="old('email', request('email'))"
            type="email" required autocomplete="email" />

        <x-ui.input name="password" :label="__('Password')" type="password" required autocomplete="new-password"
            :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()" revealable />

        <x-ui.input name="password_confirmation" :label="__('Confirm password')" type="password" required autocomplete="new-password"
            :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()" revealable />
    </x-auth-form>
</x-layouts::auth>
