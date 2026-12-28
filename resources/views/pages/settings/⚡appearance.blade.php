<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<x-pages::settings.layout>
    <x-settings.panel :heading="__('Appearance')" :description="__('Choose a color theme for this browser. System follows your device preferences.')">
        <x-ui.appearance-options class="max-w-full justify-self-start rounded-card border border-line bg-canvas p-1" />
    </x-settings.panel>
</x-pages::settings.layout>
