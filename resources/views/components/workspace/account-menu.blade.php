@props(['mobile' => false, 'more' => false])

@php($reader = auth()->user())

<x-ui.dropdown :label="$more ? __('More') : __('Account menu for :name', ['name' => $reader->name])"
    :class="$mobile ? 'lg:hidden' : 'workspace-account'"
    :trigger-class="$more ? 'workspace-mobile-link' : ($mobile ? 'size-11 justify-center' : 'gap-3 p-2 hover:bg-paper/10')"
    :panel-class="$more ? 'inset-e-0 bottom-full mb-3' : ($mobile ? 'inset-e-0 top-full mt-2' : 'inset-s-0 bottom-full mb-2')">
    <x-slot:trigger>
        @if ($more)
            <x-ui.icon name="more" class="size-6" />
            {{ __('More') }}
        @else
            <span class="grid size-10 shrink-0 place-items-center rounded-full bg-honey font-semibold text-ink" x-text="reader.initials">{{ $reader->initials() }}</span>
            @unless ($mobile)
                <span class="workspace-label flex-1 truncate font-medium" x-text="reader.name">{{ $reader->name }}</span>
                <x-ui.icon name="chevron-down" class="workspace-label size-4" />
                <span class="workspace-tip" aria-hidden="true">{{ __('Account') }}</span>
            @endunless
        @endif
    </x-slot:trigger>

    <div class="min-w-0 border-b border-line px-3 py-2">
        <p class="truncate font-semibold" x-text="reader.name">{{ $reader->name }}</p>
        <p class="truncate text-muted" x-text="reader.email">{{ $reader->email }}</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="workspace-menu-item" wire:navigate>
        <x-ui.icon name="settings" class="size-5" /> {{ __('Settings') }}
    </a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="workspace-menu-item" data-test="logout-button">
            <x-ui.icon name="logout" class="size-5" /> {{ __('Log out') }}
        </button>
    </form>
</x-ui.dropdown>
