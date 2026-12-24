<x-layouts::auth :title="__('Log in')" :editorial-heading="__('Welcome to your next chapter.')">
    <x-auth-header :title="__('Welcome back.')" :description="__('Log in to your reading journal.')" />

    <x-auth-session-status :status="session('status')" />

    @if ($teamInvitation)
        <x-team-invitation-alert :invitation="$teamInvitation" :action="__('Log in')" />
    @endif

    <x-auth-form :action="route('login.store')" :submit-label="__('Log in')" :loading-label="__('Logging in…')" submit-test="login-button">
        <x-ui.input name="email" :label="__('Email address')" :value="old('email')"
            type="email" required autocomplete="email" placeholder="email@example.com" />

        <x-ui.input name="password" :label="__('Password')" type="password" required autocomplete="current-password" revealable />

        <div class="flex flex-wrap items-center justify-between gap-x-4">
            <x-ui.checkbox name="remember" :label="__('Remember me')" :checked="(bool) old('remember')" />

            @if (Route::has('password.request'))
                <x-auth-link :href="route('password.request')">
                    {{ __('Forgot password?') }}
                </x-auth-link>
            @endif
        </div>
    </x-auth-form>

    <x-passkey-verify />

    @if (Route::has('register'))
        <p class="text-center text-sm text-muted">
            {{ __('Don\'t have an account?') }}
            <x-auth-link :href="route('register', $teamInvitation ? ['invitation' => $teamInvitation['code']] : [])" data-test="register-link">
                {{ __('Sign up') }}
            </x-auth-link>
        </p>
    @endif
</x-layouts::auth>
