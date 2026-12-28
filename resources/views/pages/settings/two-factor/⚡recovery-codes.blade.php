<?php

use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public array $recoveryCodes = [];

    /**
     * Load the recovery codes so the user can view them.
     */
    public function viewRecoveryCodes(): void
    {
        $this->loadRecoveryCodes();
    }

    public function hideRecoveryCodes(): void
    {
        $this->reset('recoveryCodes');
        $this->resetErrorBag();
    }

    /**
     * Generate new recovery codes for the user.
     */
    public function regenerateRecoveryCodes(GenerateNewRecoveryCodes $generateNewRecoveryCodes): void
    {
        abort_unless(auth()->user()->hasEnabledTwoFactorAuthentication(), 403);

        $generateNewRecoveryCodes(auth()->user());
        $this->dispatch('notify', message: __('Recovery codes regenerated.'));

        $this->loadRecoveryCodes();
    }

    /**
     * Load the recovery codes for the user.
     */
    private function loadRecoveryCodes(): void
    {
        $user = auth()->user();

        if ($user->hasEnabledTwoFactorAuthentication() && $user->two_factor_recovery_codes) {
            try {
                $this->recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            } catch (Exception) {
                $this->addError('recoveryCodes', 'Failed to load recovery codes');

                $this->recoveryCodes = [];
            }
        }
    }
}; ?>

<div class="grid min-w-0 gap-4 border-t border-line pt-5">
    <h3 class="font-semibold">{{ __('Recovery codes') }}</h3>
    <p class="settings-copy">{{ __('Save these one-time codes somewhere safe. You can use one to log in if you lose your device.') }}</p>

    @error('recoveryCodes')
        <p role="alert" class="text-sm text-danger">{{ $message }}</p>
    @enderror

    @if (filled($recoveryCodes))
        <ul class="grid min-w-0 gap-2 rounded-control bg-canvas p-4 text-center font-mono text-sm sm:grid-cols-2"
            aria-label="{{ __('Recovery codes') }}" wire:loading.class="opacity-50" wire:target="regenerateRecoveryCodes">
            @foreach ($recoveryCodes as $code)
                <li wire:key="recovery-{{ $loop->index }}" class="select-all [overflow-wrap:anywhere]">{{ $code }}</li>
            @endforeach
        </ul>
        <div class="flex flex-wrap gap-2" x-data="{ confirming: false }">
            <x-ui.button variant="secondary" wire:click="hideRecoveryCodes" loading-target="hideRecoveryCodes">{{ __('Hide recovery codes') }}</x-ui.button>
            <x-ui.button variant="ghost" x-on:click="confirming = true">{{ __('Regenerate codes') }}</x-ui.button>

            <x-ui.dialog id="replace-codes" :heading="__('Replace recovery codes?')" visible="confirming" close="confirming = false">
                <p class="settings-copy">{{ __('Your old codes will stop working immediately. Save the new codes before leaving this page.') }}</p>
                <div class="flex flex-wrap justify-end gap-2">
                    <x-ui.button variant="secondary" x-on:click="confirming = false">{{ __('Cancel') }}</x-ui.button>
                    <x-ui.button x-on:click="await $wire.regenerateRecoveryCodes(); confirming = false" wire:loading.attr="disabled" wire:target="regenerateRecoveryCodes">
                        {{ __('Regenerate codes') }}
                    </x-ui.button>
                </div>
            </x-ui.dialog>
        </div>
    @else
        <x-ui.button variant="secondary" class="justify-self-start" wire:click="viewRecoveryCodes" loading-target="viewRecoveryCodes">{{ __('View recovery codes') }}</x-ui.button>
    @endif
</div>
