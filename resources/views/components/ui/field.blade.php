@props([
    'control' => 'input',
    'type' => 'text',
    'id' => null,
    'name' => null,
    'label' => null,
    'description' => null,
    'error' => null,
    'revealable' => false,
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
                @if ($type === 'password' && $revealable)
                    <div class="relative" x-data="{ revealed: false }">
                        <input type="password" x-bind:type="revealed ? 'text' : 'password'"
                            {{ $controlAttributes->class('ui-control ui-focus min-h-11 py-2.5 pe-12') }}>

                        <button type="button" class="ui-focus absolute inset-y-0 inset-e-0 grid w-11 place-items-center rounded-control text-muted hover:text-primary"
                            aria-controls="{{ $id }}" aria-pressed="false" x-bind:aria-pressed="revealed"
                            x-on:click="revealed = !revealed" x-cloak>
                            <span class="sr-only">{{ __('Show :field', ['field' => Str::lower($label ?? __('password'))]) }}</span>
                            <x-ui.icon name="eye" class="size-5" x-show="!revealed" />
                            <x-ui.icon name="eye-off" class="size-5" x-show="revealed" />
                        </button>
                    </div>
                @else
                    <input type="{{ $type }}" {{ $controlAttributes->class('ui-control ui-focus min-h-11 py-2.5') }}>
                @endif
        @endswitch
    @endif

    @if (filled($description))
        <p id="{{ $id }}-description" class="text-sm text-muted">{{ $description }}</p>
    @endif

    @if (filled($error))
        <p id="{{ $id }}-error" class="ui-field-error text-sm font-medium text-danger" role="alert">{{ $error }}</p>
    @endif
</div>
