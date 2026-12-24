<x-layouts::auth :title="__('Forgot password')">
    <x-auth-header :title="__('Forgot password?')" :description="__('Enter your email address and we’ll send you a link to reset your password.')" />

    <x-auth-session-status :status="session('status')" />

    <x-auth-form :action="route('password.email')" :submit-label="__('Send reset link')" :loading-label="__('Sending link…')" submit-test="email-password-reset-link-button">
        <x-ui.input name="email" :label="__('Email address')" :value="old('email')"
            type="email" required autocomplete="email" placeholder="email@example.com" />
    </x-auth-form>

    <p class="text-center">
        <x-auth-link :href="route('login')">{{ __('Back to log in') }}</x-auth-link>
    </p>
</x-layouts::auth>
