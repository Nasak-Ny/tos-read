<?php

use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    #[Locked]
    public bool $requiresConfirmation;

    #[Locked]
    public string $qrCodeSvg = '';

    #[Locked]
    public string $manualSetupKey = '';

    #[Locked]
    public bool $showVerificationStep = false;

    #[Locked]
    public bool $showSetup = false;

    #[Validate('required|string|size:6', onUpdate: false)]
    public string $code = '';

    /**
     * Mount the component.
     */
    public function mount(bool $requiresConfirmation): void
    {
        $this->requiresConfirmation = $requiresConfirmation;
    }

    #[On('start-two-factor-setup')]
    public function startTwoFactorSetup(): void
    {
        $this->resetErrorBag();

        if (auth()->user()->hasEnabledTwoFactorAuthentication()) {
            $this->dispatch('two-factor-enabled');

            return;
        }

        $enableTwoFactorAuthentication = app(EnableTwoFactorAuthentication::class);
        $enableTwoFactorAuthentication(auth()->user());

        $this->loadSetupData();
        $this->showSetup = true;
    }

    /**
     * Load the two-factor authentication setup data for the user.
     */
    private function loadSetupData(): void
    {
        $user = auth()->user()?->fresh();

        try {
            if (! $user || ! $user->two_factor_secret) {
                throw new Exception('Two-factor setup secret is not available.');
            }

            $this->qrCodeSvg = $user->twoFactorQrCodeSvg();
            $this->manualSetupKey = decrypt($user->two_factor_secret);
        } catch (Exception) {
            $this->addError('setupData', 'Failed to fetch setup data.');

            $this->reset('qrCodeSvg', 'manualSetupKey');
        }
    }

    /**
     * Show the two-factor verification step if necessary.
     */
    public function showVerificationIfNecessary(): void
    {
        if ($this->requiresConfirmation) {
            $this->showVerificationStep = true;

            $this->resetErrorBag();

            return;
        }

        $this->closeModal();
        $this->dispatch('two-factor-enabled');
    }

    /**
     * Confirm two-factor authentication for the user.
     */
    public function confirmTwoFactor(ConfirmTwoFactorAuthentication $confirmTwoFactorAuthentication): void
    {
        $this->validate();

        $confirmTwoFactorAuthentication(auth()->user(), $this->code);

        $this->closeModal();

        $this->dispatch('two-factor-enabled');
    }

    /**
     * Reset two-factor verification state.
     */
    public function resetVerification(): void
    {
        $this->reset('code', 'showVerificationStep');

        $this->resetErrorBag();
    }

    /**
     * Close the two-factor authentication modal.
     */
    public function closeModal(): void
    {
        $this->reset(
            'code',
            'manualSetupKey',
            'qrCodeSvg',
            'showVerificationStep',
            'showSetup',
        );

        $this->resetErrorBag();
    }

    /**
     * Get the current modal configuration state.
     */
    #[Computed]
    public function modalConfig(): array
    {
        if ($this->showVerificationStep) {
            return [
                'title' => __('Verify authentication code'),
                'description' => __('Enter the 6-digit code from your authenticator app.'),
                'buttonText' => __('Continue'),
            ];
        }

        return [
            'title' => __('Enable two-factor authentication'),
            'description' => __('To finish enabling two-factor authentication, scan the QR code or enter the setup key in your authenticator app.'),
            'buttonText' => __('Continue'),
        ];
    }
}; ?>

<div>
    <x-ui.dialog id="two-factor-setup" :heading="$this->modalConfig['title']" visible="$wire.showSetup" close="$wire.closeModal()">
        <p class="settings-copy">{{ $this->modalConfig['description'] }}</p>

        @if ($showVerificationStep)
            <form wire:submit="confirmTwoFactor" class="grid gap-5" wire:key="verify-authenticator"
                x-data x-init="$nextTick(() => $el.querySelector('input')?.focus())">
                <x-ui.input name="code" wire:model="code" :label="__('Authentication code')" autocomplete="one-time-code"
                    inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required class="text-center font-mono tracking-[0.35em]" />

                <div class="flex flex-wrap justify-between gap-2">
                    <x-ui.button variant="secondary" wire:click="resetVerification" loading-target="resetVerification">{{ __('Back') }}</x-ui.button>
                    <x-ui.button type="submit" loading-target="confirmTwoFactor">{{ __('Confirm') }}</x-ui.button>
                </div>
            </form>
        @else
            <div wire:key="scan-authenticator" class="grid min-w-0 gap-5">
                @error('setupData')
                    <p role="alert" class="text-sm text-danger">{{ $message }}</p>
                @enderror

                @if ($qrCodeSvg)
                    <div class="mx-auto aspect-square w-full max-w-52 rounded-control bg-white p-3 text-black [&>svg]:size-full" role="img" aria-label="{{ __('Authenticator setup QR code') }}">
                        {!! $qrCodeSvg !!}
                    </div>

                    <div x-data="{ copied: false, failed: false }" class="grid min-w-0 gap-2">
                        <label for="setup-key" class="text-sm font-medium">{{ __('Manual setup key') }}</label>
                        <div class="flex min-w-0 items-center gap-2">
                            <input id="setup-key" x-ref="secret" readonly value="{{ $manualSetupKey }}" class="ui-control ui-focus min-h-11 min-w-0 font-mono text-sm" />
                            <button type="button" class="ui-focus grid size-11 shrink-0 place-items-center rounded-control border border-line text-primary"
                                aria-label="{{ __('Copy setup key') }}"
                                x-on:click="async () => {
                                    try {
                                        await navigator.clipboard.writeText($refs.secret.value);
                                        copied = true;
                                        failed = false;
                                        setTimeout(() => copied = false, 2000);
                                    } catch {
                                        failed = true;
                                        $refs.secret.select();
                                    }
                                }">
                                <x-ui.icon name="copy" x-show="!copied" class="size-5" />
                                <x-ui.icon name="check" x-show="copied" class="size-5" />
                            </button>
                        </div>
                        <p x-show="copied" class="sr-only" role="status">{{ __('Copied') }}</p>
                        <p x-show="failed" role="alert" class="text-sm text-danger">{{ __('Copy the highlighted key manually.') }}</p>
                    </div>

                    <x-ui.button wire:click="showVerificationIfNecessary" loading-target="showVerificationIfNecessary">
                        {{ $this->modalConfig['buttonText'] }}
                    </x-ui.button>
                @endif
            </div>
        @endif
    </x-ui.dialog>
</div>
