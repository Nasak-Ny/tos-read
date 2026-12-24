<x-layouts::auth :title="__('Email verification')">
    <x-auth-header :title="__('Verify your email.')" :description="__('Open the link we emailed you to verify your address and continue to your reading journal.')" />

    @if (session('status') === 'verification-link-sent')
        <x-auth-session-status :status="__('A new verification link has been sent to your email address.')" />
    @endif

    <div class="grid gap-2">
        <x-auth-form :action="route('verification.send')" :submit-label="__('Resend verification email')" :loading-label="__('Sending email…')" />
        <x-auth-form :action="route('logout')" :submit-label="__('Log out')" :loading-label="__('Logging out…')"
            variant="ghost" submit-test="logout-button" />
    </div>
</x-layouts::auth>
