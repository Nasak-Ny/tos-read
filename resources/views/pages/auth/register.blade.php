<x-layouts::auth :title="__('Register')" :editorial-heading="__('Make every page count.')">
    <x-auth-header :title="__('Start your journal.')" :description="__('Create a space for everything you learn.')" />

    <x-auth-session-status :status="session('status')" />

    @if ($teamInvitation)
        <x-team-invitation-alert :invitation="$teamInvitation" :action="__('Register')" />
    @endif

    <x-auth-form :action="route('register.store')" :submit-label="__('Create account')" :loading-label="__('Creating account…')" submit-test="register-user-button">
        <x-ui.input name="name" :label="__('Name')" :value="old('name')" required autocomplete="name" :placeholder="__('Full name')" />

        <x-ui.input name="email" :label="__('Email address')" :value="old('email')"
            type="email" required autocomplete="email" placeholder="email@example.com" />

        <x-ui.input name="password" :label="__('Password')" type="password" required autocomplete="new-password"
            :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()" revealable />

        <x-ui.input name="password_confirmation" :label="__('Confirm password')" type="password" required autocomplete="new-password"
            :passwordrules="\Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString()" revealable />
    </x-auth-form>

    <p class="text-center text-sm text-muted">
        {{ __('Already have an account?') }}
        <x-auth-link :href="route('login', $teamInvitation ? ['invitation' => $teamInvitation['code']] : [])" data-test="team-invitation-login-link">
            {{ __('Log in') }}
        </x-auth-link>
    </p>
</x-layouts::auth>
