@props([
    'control' => 'input',
    'type' => 'text',
    'id' => null,
    'name' => null,
    'label' => null,
    'description' => null,
    'error' => null,
])

@php
    $model = $attributes->wire('model')->value();
    $field = $model ?: $name;
    $id ??= 'field-'.(filled($field) ? Str::slug($field) : Str::uuid());
    $error ??= $field ? $errors->first($field) : null;
    $describedBy = implode(' ', array_filter([
        $attributes->get('aria-describedby'),
        filled($description) ? $id.'-description' : null,
        filled($error) ? $id.'-error' : null,
    ]));

    $controlAttributes = $attributes->except(['aria-describedby', 'aria-invalid'])->merge([
        'id' => $id,
        'name' => $name,
        'aria-describedby' => $describedBy ?: null,
        'aria-invalid' => filled($error) ? 'true' : $attributes->get('aria-invalid'),
    ]);
@endphp

<div class="grid gap-2">
    @if ($control === 'checkbox')
        <div class="flex min-h-11 items-center gap-3">
            <input type="checkbox" {{ $controlAttributes->class('ui-focus size-5 shrink-0 accent-primary disabled:cursor-not-allowed disabled:opacity-60') }}>

            @if ($label)
                <label for="{{ $id }}" class="text-sm font-medium text-foreground">{{ $label }}</label>
            @endif
        </div>
    @else
        @if ($label)
            <label for="{{ $id }}" class="text-sm font-medium text-foreground">{{ $label }}</label>
        @endif

        @switch($control)
            @case('textarea')
                <textarea {{ $controlAttributes->except('value')->class('ui-control ui-focus min-h-24 resize-y py-2.5')->merge(['rows' => 3]) }}>{{ $slot->isEmpty() ? $attributes->get('value') : $slot }}</textarea>
                @break

            @case('select')
                <div class="relative">
                    <select {{ $controlAttributes->class(['ui-control ui-focus min-h-11 py-2.5', 'appearance-none pe-9' => ! $attributes->has('multiple')]) }}>
                        {{ $slot }}
                    </select>

                    @unless ($attributes->has('multiple'))
                        <x-ui.icon name="chevron-down" class="pointer-events-none absolute inset-e-3 top-1/2 size-4 -translate-y-1/2 text-muted" />
                    @endunless
                </div>
                @break

            @default
                <input type="{{ $type }}" {{ $controlAttributes->class('ui-control ui-focus min-h-11 py-2.5') }}>
        @endswitch
    @endif

    @if (filled($description))
        <p id="{{ $id }}-description" class="text-sm text-muted">{{ $description }}</p>
    @endif

    @if (filled($error))
        <p id="{{ $id }}-error" class="text-sm font-medium text-danger" role="alert">{{ $error }}</p>
    @endif
</div>
