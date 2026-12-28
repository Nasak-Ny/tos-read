<?php

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;

    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name, email: $user->email, initials: $user->initials());

        $this->dispatch('notify', message: __('Profile updated.'));
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }
}; ?>

<x-pages::settings.layout>
    <x-settings.panel :heading="__('Profile')" :description="__('Update your name and email address.')">
        <form wire:submit="updateProfileInformation" class="settings-form">
            <x-ui.input wire:model="name" name="name" :label="__('Name')" autocomplete="name" required />

            <x-ui.input wire:model="email" name="email" :label="__('Email address')" type="email" autocomplete="email" required />

            @if ($this->hasUnverifiedEmail)
                <div class="rounded-control border border-line bg-canvas p-4 text-sm">
                    <p>{{ __('Your email address is unverified.') }}</p>
                    <x-ui.button variant="ghost" wire:click="resendVerificationNotification" loading-target="resendVerificationNotification" class="-ms-4 underline underline-offset-4">
                        {{ __('Resend verification email') }}
                    </x-ui.button>

                    @if (session('status') === 'verification-link-sent')
                        <p role="status" class="text-primary">{{ __('A new verification link has been sent to your email address.') }}</p>
                    @endif
                </div>
            @endif

            <x-ui.button type="submit" loading-target="updateProfileInformation" class="sm:justify-self-start" data-test="update-profile-button">
                {{ __('Save changes') }}
            </x-ui.button>
        </form>
    </x-settings.panel>
</x-pages::settings.layout>
