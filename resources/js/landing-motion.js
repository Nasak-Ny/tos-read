import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { animateHeroBook } from './hero-book-motion';

gsap.registerPlugin(ScrollTrigger);

window.addEventListener('landing:restore-scroll-history', ({ detail }) => {
    ScrollTrigger.clearScrollMemory(detail);
}, { once: true });

function animateHero(root, hero, desktop, room) {
    const select = gsap.utils.selector(hero);

    const entrance = gsap.timeline({ defaults: { ease: 'power2.out' } })
        .from(root.querySelector('[data-landing-nav]'), { opacity: 0, duration: 0.48 }, 0)
        .from(select('[data-hero-line]'), { opacity: 0, y: 24, duration: 0.62, stagger: 0.14 }, 0.12)
        .from(select('[data-hero-copy]'), { opacity: 0, y: 12, duration: 0.52, stagger: 0.09 }, 0.42);

    if (room) {
        const stopPrototype = animateHeroBook(gsap, hero, desktop);

        if (stopPrototype) {
            entrance.from(select('[data-hero-book-slide]'), { opacity: 0, y: 14, duration: 0.68 }, 0.18);

            return stopPrototype;
        }
    }

    entrance
        .from(select('[data-hero-book]'), { opacity: 0, y: 36, duration: 0.92, clearProps: 'transform' }, 0.21)
        .from(select('[data-hero-highlight]'), { opacity: 0, y: 16, duration: 0.53 }, 0.77)
        .from(select('[data-hero-word]'), { opacity: 0, y: 16, duration: 0.57 }, 1.04)
        .from(select('[data-hero-word] [data-vocabulary-definition], [data-hero-word] [data-vocabulary-example]'), {
            autoAlpha: 0, y: 4, duration: 0.22, stagger: 0.08,
        }, 1.18);

    const translation = select('[data-hero-word] [data-vocabulary-translation]')[0];

    if (translation) {
        gsap.set(translation, { autoAlpha: 0, y: 4 });
        entrance.to(translation, { autoAlpha: 1, y: 0, duration: 0.25 }, 1.52);
    }

    gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.45 },
    })
        .to(select('[data-hero-book-drift]'), { y: desktop ? -78 : -28 }, 0)
        .to(select('[data-hero-highlight-drift]'), { y: desktop ? -48 : -18 }, 0)
        .to(select('[data-hero-word-drift]'), { y: desktop ? -115 : -36 }, 0);
}

function animateLibrary(section, desktop) {
    const books = gsap.utils.toArray('[data-library-book]', section);
    const positions = [
        { x: -84, y: 53, rotationY: -70, rotationZ: -12 },
        { x: -38, y: 88, rotationY: 76, rotationZ: 9 },
        { x: 9, y: 110, rotationY: -103, rotationZ: -7 },
        { x: 35, y: 77, rotationY: 90, rotationZ: 10 },
        { x: 80, y: 55, rotationY: -62, rotationZ: 13 },
    ];

    if (!desktop) {
        gsap.from(books, {
            y: 18,
            rotationY: (index) => (index % 2 === 0 ? -22 : 22),
            duration: 0.65,
            stagger: 0.08,
            ease: 'power2.out',
            scrollTrigger: { trigger: books[0], start: 'top 88%', once: true },
        });
        return;
    }

    const timeline = gsap.timeline({
        scrollTrigger: { trigger: section, start: 'top 90%', end: 'top 23%', scrub: 0.7 },
    });

    books.forEach((book, index) => {
        timeline.from(book, { ...positions[index], scale: 0.92, duration: 0.86, ease: 'power2.out' }, index * 0.1);
    });
}

function animateNotes(section, desktop) {
    const select = gsap.utils.selector(section);

    gsap.timeline({
        defaults: { ease: 'power2.out' },
        scrollTrigger: { trigger: select('[data-notes-paper]')[0], start: 'top 82%', once: true },
    })
        .from(select('[data-notes-paper]'), { y: 24, duration: 0.55 })
        .from(select('[data-notes-highlight]'), { scaleX: 0, duration: 0.6 }, 0.32)
        .from(select('[data-notes-saved]'), { x: desktop ? -38 : 0, y: 15, opacity: 0, duration: 0.58 }, 0.8)
        .from(select('[data-notes-reflection]'), { y: 16, opacity: 0, duration: 0.53 }, 1.13);
}

function animateVocabulary(section) {
    const select = gsap.utils.selector(section);
    const translation = select('[data-vocabulary-translation]')[0];

    const timeline = gsap.timeline({
        defaults: { ease: 'power2.out' },
        scrollTrigger: { trigger: select('[data-vocabulary-word]')[0], start: 'top 88%', once: true },
    })
        .from(select('[data-vocabulary-word]'), { y: 8, autoAlpha: 0, duration: 0.38 })
        .from(select('[data-vocabulary-definition], [data-vocabulary-example], [data-vocabulary-note]'), {
            y: 8, autoAlpha: 0, duration: 0.32, stagger: 0.13,
        }, 0.27);

    if (translation) {
        gsap.set(translation, { autoAlpha: 0, y: 6 });
        timeline.to(translation, { autoAlpha: 1, y: 0, duration: 0.28 }, 0.88);
    }
}

function animateClosing(section, desktop) {
    const select = gsap.utils.selector(section);

    gsap.timeline({
        defaults: { ease: 'power2.out', duration: 0.68 },
        scrollTrigger: { trigger: section, start: 'top 83%', once: true },
    })
        .from(select('[data-closing-copy]'), { y: 15, opacity: 0 })
        .from(select('[data-closing-stack]'), { y: 24, opacity: 0 }, 0.12);

    if (desktop) {
        gsap.fromTo(select('[data-closing-drift]'), { y: 15 }, {
            y: -15,
            ease: 'none',
            scrollTrigger: { trigger: section, start: 'top bottom', end: 'bottom bottom', scrub: 0.6 },
        });
    }
}

export function animateLanding(root) {
    const media = gsap.matchMedia(root);

    try {
        media.add({
            motion: '(prefers-reduced-motion: no-preference)',
            desktop: '(min-width: 64rem)',
            room: '(min-height: 32rem)',
        }, ({ conditions }) => {
            if (!conditions.motion) return;

            const { desktop, room } = conditions;
            const stopHero = animateHero(root, root.querySelector('[data-landing-hero]'), desktop, room);
            animateLibrary(root.querySelector('[data-landing-library]'), desktop);
            animateNotes(root.querySelector('[data-landing-notes]'), desktop);
            animateVocabulary(root.querySelector('[data-landing-vocabulary]'));
            animateClosing(root.querySelector('[data-landing-closing]'), desktop);

            return stopHero;
        });
    } catch (error) {
        media.revert();
        console.warn('Landing animations could not start.', error);
    }

    return () => media.revert();
}
