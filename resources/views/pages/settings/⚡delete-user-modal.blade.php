<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div x-data="{ open: false }" x-on:confirm-user-deletion.window="open = true">
    <x-ui.dialog id="confirm-user-deletion" :heading="__('Delete account')" visible="open" close="open = false">
        <form method="POST" wire:submit="deleteUser" class="grid gap-5">
            <p>{{ __('Enter your password to permanently delete your account and its data.') }}</p>
            <x-ui.input wire:model="password" :label="__('Password')" type="password" autocomplete="current-password" revealable required />

            <div class="flex flex-wrap justify-end gap-2">
                <x-ui.button variant="secondary" x-on:click="open = false">{{ __('Cancel') }}</x-ui.button>
                <x-ui.button variant="danger" type="submit" loading-target="deleteUser" data-test="confirm-delete-user-button">
                    {{ __('Delete account') }}
                </x-ui.button>
            </div>
        </form>
    </x-ui.dialog>
</div>
