function moveCardFromPage(timeline, card, anchor, start) {
    function distance(edge, size) {
        const pageWord = anchor.getBoundingClientRect();
        const cardPosition = card.parentElement.getBoundingClientRect();

        return pageWord[edge] + pageWord[size] / 2 - cardPosition[edge] - cardPosition[size] / 2;
    }

    timeline.fromTo(card, {
        x: () => distance('left', 'width'),
        y: () => distance('top', 'height'),
        scale: 0.62,
        autoAlpha: 0,
    }, {
        x: 0,
        y: 0,
        scale: 1,
        autoAlpha: 1,
        duration: 0.42,
        ease: 'power2.out',
        immediateRender: false,
    }, start);
}

export function animateHeroBook(gsap, hero, desktop) {
    const prototype = hero.querySelector('[data-hero-prototype]');

    if (!prototype || !CSS.supports('transform-style', 'preserve-3d') || !CSS.supports('perspective', '1px')) {
        return null;
    }

    const context = gsap.context(() => {}, hero);

    function reset() {
        context.revert();
        hero.removeAttribute('data-hero-enhanced');
        prototype.hidden = true;
    }

    try {
        hero.setAttribute('data-hero-enhanced', '');
        prototype.hidden = false;

        context.add(() => {
            const art = hero.querySelector('.landing-hero-art');
            const scene = art.querySelector('[data-hero-scene]');
            const model = gsap.utils.selector(scene);
            const slide = model('[data-hero-book-slide]')[0];
            const passage = model('[data-hero-passage]')[0];
            const keyword = model('[data-hero-keyword]')[0];
            const highlight = art.querySelector('[data-hero-highlight]');
            const vocabulary = art.querySelector('[data-hero-word]');
            const pin = desktop ? hero : art;

            gsap.set(slide, { xPercent: -24 });
            gsap.set([highlight, vocabulary], { autoAlpha: 0 });

            const timeline = gsap.timeline({
                scrollTrigger: {
                    trigger: pin,
                    pin: true,
                    start: () => desktop
                        ? 'top top'
                        : 'top ' + Math.max(24, Math.round((window.innerHeight - art.offsetHeight) * 0.44)) + 'px',
                    end: () => '+=' + Math.round(desktop
                        ? gsap.utils.clamp(490, 770, window.innerHeight * 0.74)
                        : gsap.utils.clamp(335, 480, window.innerHeight * 0.57)),
                    scrub: 0.42,
                    anticipatePin: 1,
                    invalidateOnRefresh: true,
                },
            });

            timeline
                .to(art.querySelector('[data-hero-cue]'), { autoAlpha: 0, duration: 0.18 }, 0.08)
                .to(model('[data-hero-cover]'), { rotationY: -180, z: -4, duration: 0.72, ease: 'sine.inOut' }, 0.04)
                .to(slide, { xPercent: 0, duration: 0.72, ease: 'sine.inOut' }, 0.04)
                .to(model('[data-hero-shadow]'), { scaleX: 1, duration: 0.7, ease: 'sine.inOut' }, 0.04)
                .to(passage, { '--hero-highlight-size': '100%', duration: 0.34, ease: 'power1.inOut' }, 0.84)
                .to(keyword, { '--hero-word-line': '100%', duration: 0.25 }, 1.26);

            moveCardFromPage(timeline, highlight, passage, 1.09);
            moveCardFromPage(timeline, vocabulary, keyword, 1.44);

            timeline.from(vocabulary.querySelectorAll('[data-vocabulary-definition], [data-vocabulary-example]'), {
                autoAlpha: 0, y: 4, duration: 0.22, stagger: 0.08,
            }, 1.59);

            const translation = vocabulary.querySelector('[data-vocabulary-translation]');

            if (translation) {
                gsap.set(translation, { autoAlpha: 0, y: 5 });
                timeline.to(translation, { autoAlpha: 1, y: 0, duration: 0.23 }, 1.92);
            }

            timeline.to(scene, { y: -9, duration: 0.42, ease: 'none' }, 1.88);
        });
    } catch (error) {
        reset();
        console.warn('The interactive hero book could not start.', error);

        return null;
    }

    return reset;
}
