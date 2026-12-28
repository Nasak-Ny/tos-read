<?php

use App\Concerns\PasswordValidationRules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Livewire\Attributes\Title;
use Livewire\Component;
use Laravel\Passkeys\Actions\DeletePasskey;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;

new #[Title('Security settings')] class extends Component {
    use PasswordValidationRules;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    #[Locked]
    public bool $canManageTwoFactor;

    #[Locked]
    public bool $twoFactorEnabled = false;

    #[Locked]
    public bool $requiresConfirmation = false;

    #[Locked]
    public bool $canManagePasskeys;

    #[Locked]
    public array $passkeys = [];

    #[Locked]
    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingPasskeyId = null;

    #[Locked]
    public string $deletingPasskeyName = '';

    /**
     * Mount the component.
     */
    public function mount(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        $this->canManageTwoFactor = Features::canManageTwoFactorAuthentication();

        if ($this->canManageTwoFactor) {
            if (Fortify::confirmsTwoFactorAuthentication() && is_null(auth()->user()->two_factor_confirmed_at)) {
                $disableTwoFactorAuthentication(auth()->user());
            }

            $this->twoFactorEnabled = auth()->user()->hasEnabledTwoFactorAuthentication();
            $this->requiresConfirmation = Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm');
        }

        $this->canManagePasskeys = Features::canManagePasskeys();

        if ($this->canManagePasskeys) {
            $this->loadPasskeys();
        }
    }

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => $this->currentPasswordRules(),
                'password' => $this->passwordRules(),
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => $validated['password'],
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('notify', message: __('Password updated.'));
    }

    /**
     * Load the user's passkeys.
     */
    public function loadPasskeys(): void
    {
        abort_unless($this->canManagePasskeys, 403);

        $this->passkeys = auth()->user()->passkeys()
            ->select(['id', 'name', 'credential', 'created_at', 'last_used_at'])
            ->latest()
            ->get()
            ->map(fn ($passkey) => [
                'id' => $passkey->id,
                'name' => $passkey->name,
                'authenticator' => $passkey->authenticator,
                'created_at_diff' => $passkey->created_at->diffForHumans(),
                'last_used_at_diff' => $passkey->last_used_at?->diffForHumans(),
            ])
            ->toArray();
    }

    /**
     * Show the delete confirmation modal.
     */
    public function confirmDelete(int $passkeyId): void
    {
        abort_unless($this->canManagePasskeys, 403);

        $passkey = auth()->user()->passkeys()->findOrFail($passkeyId);

        $this->deletingPasskeyId = $passkey->id;
        $this->deletingPasskeyName = $passkey->name;
        $this->showDeleteModal = true;
    }

    /**
     * Delete the passkey.
     */
    public function deletePasskey(DeletePasskey $deletePasskey): void
    {
        abort_unless($this->canManagePasskeys, 403);

        if (! $this->deletingPasskeyId) {
            return;
        }

        $passkey = auth()->user()->passkeys()->findOrFail($this->deletingPasskeyId);

        $deletePasskey(auth()->user(), $passkey);

        $this->closeDeleteModal();
        $this->loadPasskeys();
        $this->dispatch('notify', message: __('Passkey removed.'));
    }

    /**
     * Close the delete confirmation modal.
     */
    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deletingPasskeyId = null;
        $this->deletingPasskeyName = '';
    }

    /**
     * Handle the two-factor authentication enabled event.
     */
    #[On('two-factor-enabled')]
    public function onTwoFactorEnabled(): void
    {
        $this->twoFactorEnabled = auth()->user()->hasEnabledTwoFactorAuthentication();
        $this->dispatch('notify', message: __('Two-factor authentication enabled.'));
    }

    /**
     * Disable two-factor authentication for the user.
     */
    public function disable(DisableTwoFactorAuthentication $disableTwoFactorAuthentication): void
    {
        abort_unless($this->canManageTwoFactor, 403);

        $disableTwoFactorAuthentication(auth()->user());

        $this->twoFactorEnabled = false;
        $this->dispatch('notify', message: __('Two-factor authentication disabled.'));
    }
}; ?>

<x-pages::settings.layout>
    <x-settings.panel :heading="__('Update password')" :description="__('Choose a strong password you don’t use anywhere else.')">
        <form method="POST" wire:submit="updatePassword" class="settings-form">
            <x-ui.input wire:model="current_password" name="current_password" type="password"
                :label="__('Current password')" autocomplete="current-password" required revealable />

            <x-ui.input wire:model="password" name="password" type="password" :label="__('New password')"
                autocomplete="new-password" passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}" required revealable />

            <x-ui.input wire:model="password_confirmation" name="password_confirmation" type="password"
                :label="__('Confirm password')" autocomplete="new-password" required revealable />

            <x-ui.button type="submit" loading-target="updatePassword" data-test="update-password-button" class="sm:justify-self-start">
                {{ __('Save password') }}
            </x-ui.button>
        </form>
    </x-settings.panel>

    @if ($canManageTwoFactor)
        <x-settings.panel :heading="__('Two-factor authentication')" :description="__('Use a code from your authenticator app when you log in with a password.')">
            @if ($twoFactorEnabled)
                <div class="flex flex-wrap items-center justify-between gap-4" x-data="{ confirming: false }">
                    <x-ui.badge><x-ui.icon name="check" class="size-4" /> {{ __('Enabled') }}</x-ui.badge>

                    <x-ui.button variant="secondary" x-on:click="confirming = true">{{ __('Disable 2FA') }}</x-ui.button>

                    <x-ui.dialog id="disable-two-factor" :heading="__('Disable two-factor authentication?')" visible="confirming" close="confirming = false">
                        <p class="settings-copy">{{ __('You’ll be able to log in with your password alone. Your recovery codes will stop working.') }}</p>
                        <div class="flex flex-wrap justify-end gap-2">
                            <x-ui.button variant="secondary" x-on:click="confirming = false">{{ __('Cancel') }}</x-ui.button>
                            <x-ui.button variant="danger" wire:click="disable" loading-target="disable">{{ __('Disable 2FA') }}</x-ui.button>
                        </div>
                    </x-ui.dialog>
                </div>
                <livewire:pages::settings.two-factor.recovery-codes />
            @else
                <div>
                    <x-ui.button wire:click="$dispatch('start-two-factor-setup')" wire:loading.attr="disabled">
                        <x-ui.icon name="shield" class="size-5" />
                        {{ __('Enable 2FA') }}
                    </x-ui.button>
                </div>
                <livewire:pages::settings.two-factor-setup-modal :requires-confirmation="$requiresConfirmation" />
            @endif
        </x-settings.panel>
    @endif

    @if ($canManagePasskeys)
        <x-settings.panel :heading="__('Passkeys')" :description="__('Manage your passkeys for passwordless sign-in')">
            <div class="grid min-w-0 gap-4">
                @forelse ($passkeys as $passkey)
                    <div class="flex min-w-0 items-center gap-3 border-b border-line pb-4" wire:key="passkey-{{ $passkey['id'] }}">
                        <x-ui.icon name="fingerprint" class="size-6 text-primary" />

                        <div class="min-w-0 flex-1 space-y-1 [overflow-wrap:anywhere]">
                            <p class="font-semibold">{{ $passkey['name'] }}</p>
                            @if ($passkey['authenticator'])
                                <x-ui.badge>{{ $passkey['authenticator'] }}</x-ui.badge>
                            @endif
                            <p class="text-xs text-muted">
                                {{ __('Added :time', ['time' => $passkey['created_at_diff']]) }}
                                @if ($passkey['last_used_at_diff'])
                                    · {{ __('Last used :time', ['time' => $passkey['last_used_at_diff']]) }}
                                @endif
                            </p>
                        </div>

                        <button type="button" class="ui-focus grid size-11 shrink-0 place-items-center rounded-control text-danger hover:bg-danger/10"
                            aria-label="{{ __('Remove passkey :name', ['name' => $passkey['name']]) }}"
                            wire:click="confirmDelete({{ $passkey['id'] }})" wire:loading.attr="disabled">
                            <x-ui.icon name="trash" class="size-5" />
                        </button>
                    </div>
                @empty
                    <x-ui.empty-state :heading="__('No passkeys yet')" icon="fingerprint" :description="__('Add a passkey to sign in without a password')" />
                @endforelse

                <x-passkey-registration />
            </div>

            <x-ui.dialog id="remove-passkey" :heading="__('Remove passkey?')" visible="$wire.showDeleteModal" close="$wire.closeDeleteModal()">
                <p class="settings-copy [overflow-wrap:anywhere]">{{ __('You’ll no longer be able to sign in with “:name”.', ['name' => $deletingPasskeyName]) }}</p>
                <div class="flex flex-wrap justify-end gap-2">
                    <x-ui.button variant="secondary" wire:click="closeDeleteModal" loading-target="closeDeleteModal">{{ __('Cancel') }}</x-ui.button>
                    <x-ui.button variant="danger" wire:click="deletePasskey" loading-target="deletePasskey">{{ __('Remove passkey') }}</x-ui.button>
                </div>
            </x-ui.dialog>
        </x-settings.panel>
    @endif
</x-pages::settings.layout>
