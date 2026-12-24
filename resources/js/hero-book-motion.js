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

function turnPage(timeline, leaf, restingDepth, start) {
    const curl = leaf.querySelector('[data-hero-curl]');

    timeline
        .set(leaf, { '--hero-leaf-fold': '22%' }, start)
        .set(curl, { visibility: 'visible' }, start)
        .to(leaf, { rotationY: -180, z: restingDepth, duration: 0.54, ease: 'sine.inOut' }, start)
        .to(curl, { rotationY: -31, duration: 0.22, ease: 'sine.out' }, start)
        .to(curl, { rotationY: 0, duration: 0.28, ease: 'sine.inOut' }, start + 0.25)
        .set(leaf, { '--hero-leaf-fold': '0%' }, start + 0.54)
        .set(curl, { visibility: 'hidden' }, start + 0.54);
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
            const firstLeaf = model('[data-hero-leaf="first"]')[0];
            const secondLeaf = model('[data-hero-leaf="second"]')[0];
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
                        ? gsap.utils.clamp(730, 1150, window.innerHeight * 1.11)
                        : gsap.utils.clamp(500, 720, window.innerHeight * 0.86)),
                    scrub: 0.42,
                    anticipatePin: 1,
                    invalidateOnRefresh: true,
                },
            });

            timeline
                .to(art.querySelector('[data-hero-cue]'), { autoAlpha: 0, duration: 0.18 }, 0.08)
                .to(model('[data-hero-cover]'), { rotationY: -180, z: -4, duration: 0.72, ease: 'sine.inOut' }, 0.04)
                .to(slide, { xPercent: 0, duration: 0.72, ease: 'sine.inOut' }, 0.04)
                .to(model('[data-hero-shadow]'), { scaleX: 1, duration: 0.7, ease: 'sine.inOut' }, 0.04);

            turnPage(timeline, firstLeaf, 2, 0.83);
            turnPage(timeline, secondLeaf, 5, 1.4);

            timeline
                .to(passage, { '--hero-highlight-size': '100%', duration: 0.34, ease: 'power1.inOut' }, 1.99)
                .to(keyword, { '--hero-word-line': '100%', duration: 0.25 }, 2.41);

            moveCardFromPage(timeline, highlight, passage, 2.24);
            moveCardFromPage(timeline, vocabulary, keyword, 2.59);

            timeline.to(scene, { y: -9, duration: 0.42, ease: 'none' }, 3.03);
        });
    } catch (error) {
        reset();
        console.warn('The interactive hero book could not start.', error);

        return null;
    }

    return reset;
}
