@php
    $paper = asset('images/landing/reading-paper.webp');
@endphp

<div class="hero-book-prototype" data-hero-prototype hidden style="--hero-paper-texture: url('{{ $paper }}')">
    <div class="hero-book-scene" data-hero-scene aria-hidden="true">
        <div class="hero-book-shadow" data-hero-shadow></div>

        <div class="hero-book-position">
            <div class="hero-book-slide" data-hero-book-slide>
                <div class="hero-book-rig">
                    <div class="hero-book-back"></div>
                    <div class="hero-book-spine"></div>
                    <div class="hero-book-edge hero-book-edge-end"></div>
                    <div class="hero-book-edge hero-book-edge-bottom"></div>

                    <div class="hero-book-reading-page hero-book-paper">
                        <div class="hero-book-print">
                            <span class="hero-book-running-head">Reading journal</span>
                            <span class="hero-book-rule-set" aria-hidden="true"></span>
                            <p class="hero-book-topic" data-hero-keyword>Curiosity</p>
                            <span class="hero-book-rule-set" aria-hidden="true"></span>
                            <span class="hero-book-folio">05</span>
                        </div>
                    </div>

                    <div class="hero-book-leaf hero-book-leaf-second" data-hero-leaf="second">
                        <div class="hero-book-face hero-book-paper hero-book-face-front">
                            <span class="hero-book-ink-rules"></span>
                        </div>
                        <div class="hero-book-face hero-book-paper hero-book-face-reverse">
                            <div class="hero-book-print">
                                <span class="hero-book-running-head">Reading journal</span>
                                <p class="hero-book-excerpt" data-hero-passage>
                                    <mark>A smaller, kinder habit builds a deeper understanding.</mark>
                                </p>
                                <span class="hero-book-rule-set" aria-hidden="true"></span>
                                <span class="hero-book-folio">04</span>
                            </div>
                        </div>
                        <div class="hero-book-curl" data-hero-curl>
                            <div class="hero-book-face hero-book-paper hero-book-face-front"></div>
                            <div class="hero-book-face hero-book-paper hero-book-face-reverse"></div>
                        </div>
                    </div>

                    <div class="hero-book-leaf hero-book-leaf-first" data-hero-leaf="first">
                        <div class="hero-book-face hero-book-paper hero-book-face-front">
                            <span class="hero-book-ink-rules"></span>
                        </div>
                        <div class="hero-book-face hero-book-paper hero-book-face-reverse">
                            <span class="hero-book-ink-rules"></span>
                        </div>
                        <div class="hero-book-curl" data-hero-curl>
                            <div class="hero-book-face hero-book-paper hero-book-face-front"></div>
                            <div class="hero-book-face hero-book-paper hero-book-face-reverse"></div>
                        </div>
                    </div>

                    <div class="hero-book-cover" data-hero-cover>
                        <div class="hero-book-face hero-book-cover-outside hero-book-face-front">
                            <img src="{{ asset('images/landing/books/grow.webp') }}" alt="" width="1024" height="1536" decoding="async">
                        </div>
                        <div class="hero-book-face hero-book-cover-inside hero-book-face-reverse">
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <p class="hero-book-scroll-cue" data-hero-cue>
        <x-ui.icon name="chevron-down" class="size-4" />
        Scroll to open
    </p>
</div>
