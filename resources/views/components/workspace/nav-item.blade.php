@props(['route', 'icon', 'label', 'active' => false, 'mobile' => false])

<a href="{{ route($route) }}" wire:navigate @if ($active) aria-current="page" @endif
    {{ $attributes->class(['ui-focus', 'workspace-nav-link' => ! $mobile, 'workspace-mobile-link' => $mobile]) }} aria-label="{{ $label }}">
    <x-ui.icon :name="$icon" class="size-6" />
    <span class="workspace-label">{{ $label }}</span>
    @unless ($mobile)
        <span class="workspace-tip" aria-hidden="true">{{ $label }}</span>
    @endunless
</a>
