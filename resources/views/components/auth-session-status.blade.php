@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->class('auth-feedback rounded-control border border-line bg-surface px-4 py-3 text-sm text-foreground') }}>
        {{ $status }}
    </div>
@endif
