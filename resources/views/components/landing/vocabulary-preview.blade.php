@props(['compact' => false, 'khmerTranslation' => null])

<div {{ $attributes->class([
    'landing-demo-card landing-vocabulary-entry',
    'landing-paper-card landing-vocabulary-entry-compact' => $compact,
]) }}>
    <div data-vocabulary-word>
        <p class="landing-vocabulary-caption">
            <x-ui.icon name="book-open" class="size-4" />
            <span>{{ $compact ? 'Vocabulary' : 'Vocabulary notebook' }}</span>
        </p>

        <div class="landing-vocabulary-word">
            <p>Curiosity</p>
            <span class="landing-vocabulary-part">noun</span>
        </div>
    </div>

    <dl class="landing-vocabulary-fields">
        <div data-vocabulary-definition>
            <dt>Definition</dt>
            <dd dir="auto">A desire to learn or know more.</dd>
        </div>
        <div data-vocabulary-example>
            <dt>Example</dt>
            <dd dir="auto">“Curiosity made me turn the page.”</dd>
        </div>
        @unless ($compact)
            <div class="landing-vocabulary-note" data-vocabulary-note>
                <dt>Personal note</dt>
                <dd dir="auto">Keep asking why as I read.</dd>
            </div>
        @endunless
    </dl>

    @if (filled($khmerTranslation))
        <details class="landing-vocabulary-translation group" data-vocabulary-translation>
            <summary class="ui-focus">
                Khmer translation
                <x-ui.icon name="chevron-down" class="size-4 group-open:rotate-180" />
            </summary>
            <p lang="km" dir="auto">{{ $khmerTranslation }}</p>
        </details>
    @endif
</div>
