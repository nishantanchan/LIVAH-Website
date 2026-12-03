/*
 * LIVAH motion layer: smooth scrolling (Lenis) and scroll animations (GSAP, ScrollTrigger, SplitText).
 *
 * The page is fully visible without this file. Animations only hide what is still below the fold,
 * nothing runs for visitors who ask for reduced motion, and pointer effects only run with a mouse.
 */
(() => {
    'use strict';

    const { gsap, ScrollTrigger, SplitText, Lenis } = window;
    if (!gsap || !ScrollTrigger || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger, SplitText);
    gsap.defaults({ ease: 'expo.out', duration: 1.2 });

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const belowFold = (el) => el.getBoundingClientRect().top > window.innerHeight * 0.9;
    const onEnter = (trigger, start = 'top 86%') => ({ trigger, start, once: true });
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    // Older or low-power machines: keep native scrolling and skip the heavier scroll effects.
    const lowPower = (navigator.hardwareConcurrency || 8) <= 4 || (navigator.deviceMemory || 8) <= 4;

    /* 1. Smooth scrolling, driven by GSAP's clock so ScrollTrigger stays in sync */
    if (Lenis && !lowPower) {
        const lenis = new Lenis({ lerp: 0.14, wheelMultiplier: 1 });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((time) => lenis.raf(time * 1000));
        gsap.ticker.lagSmoothing(0);
        document.addEventListener('nav:toggle', (e) => (e.detail ? lenis.stop() : lenis.start()));
        $$('a[href^="#"]:not(.skip-link)').forEach((link) => {
            const target = link.hash.length > 1 && document.getElementById(link.hash.slice(1));
            if (!target) return;
            link.addEventListener('click', (e) => { e.preventDefault(); lenis.scrollTo(target, { duration: 1.6 }); });
        });
    }

    /* 2. Thin gold reading-progress line along the top of the window */
    const progress = document.createElement('div');
    progress.className = 'scroll-progress';
    progress.setAttribute('aria-hidden', 'true');
    document.body.append(progress);
    gsap.to(progress, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: 0.3 } });

    /* 3. Headings rise line by line out of a mask */
    const splitLines = (el) => SplitText.create(el, {
        type: 'lines', mask: 'lines', linesClass: 'split-line', autoSplit: true,
        onSplit: (self) => gsap.from(self.lines, { yPercent: 110, duration: 1.4, stagger: 0.12, scrollTrigger: onEnter(el) }),
    });

    /* 4. Blocks marked data-reveal fade up; their headings split into lines */
    $$('[data-reveal]').forEach((block) => {
        if (!belowFold(block)) return;
        gsap.from(block, { autoAlpha: 0, y: 48, scrollTrigger: onEnter(block) });
        $$('.section-heading__title, .intro__statement, .cta-band__title, .split__body > h2', block).forEach(splitLines);
    });

    /* 5. Groups marked data-reveal-stagger: photo cards are unveiled like a curtain, others fade up in turn */
    $$('[data-reveal-stagger]').forEach((group) => {
        const items = [...group.children].filter(belowFold);
        if (!items.length) return;
        const photo = (item) => $('.category-card__media, .product-card__media', item);

        items.forEach((item) => {
            const media = photo(item);
            if (media) {
                gsap.set(item.classList.contains('category-card') ? item : media, { clipPath: 'inset(100% 0% 0% 0%)' });
                gsap.set($('.media', media), { scale: 1.35 });
                gsap.set($('.category-card__body, .product-card__body', item), { autoAlpha: 0, y: 24 });
            } else {
                gsap.set(item, { autoAlpha: 0, y: 56 });
            }
        });

        ScrollTrigger.batch(items, {
            start: 'top 90%',
            once: true,
            onEnter: (batch) => batch.forEach((item, i) => {
                const media = photo(item);
                const delay = i * 0.12;
                if (!media) {
                    gsap.to(item, { autoAlpha: 1, y: 0, delay });
                    return;
                }
                const wipe = item.classList.contains('category-card') ? item : media;
                gsap.to(wipe, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.5, ease: 'expo.inOut', delay, clearProps: 'clipPath' });
                gsap.to($('.media', media), { scale: 1, duration: 2, ease: 'expo.out', delay: delay + 0.2, clearProps: 'transform' });
                gsap.to($('.category-card__body, .product-card__body', item), { autoAlpha: 1, y: 0, delay: delay + 0.6 });
            }),
        });
    });

    /* 6. Counters */
    $$('[data-count]').forEach((el) => {
        if (!belowFold(el)) return;
        const counter = { value: 0 };
        el.textContent = '0';
        gsap.to(counter, {
            value: Number(el.dataset.count) || 0, duration: 2.2, ease: 'power3.out', scrollTrigger: onEnter(el),
            onUpdate: () => { el.textContent = String(Math.round(counter.value)); },
        });
    });

    /* 7. Hero: the photo drifts and the text lifts away as you scroll past */
    const hero = $('.hero');
    if (hero && finePointer && !lowPower) {
        const scrub = { trigger: hero, start: 'top top', end: 'bottom top', scrub: true };
        gsap.to('.hero__media', { yPercent: 12, ease: 'none', force3D: true, scrollTrigger: scrub });
        gsap.to('.hero__inner', { yPercent: -18, autoAlpha: 0, ease: 'none', force3D: true, scrollTrigger: { ...scrub, end: '75% top' } });
    }

    /* 8. Depth: photos move at slightly different speeds to the page */
    const drift = (selector, from, to, start = 'top bottom') => $$(selector).forEach((el) => gsap.fromTo(el, from, {
        ...to, ease: 'none', scrollTrigger: { trigger: el.parentElement, start, end: 'bottom top', scrub: true },
    }));
    drift('.image-stack__main img', { yPercent: -7, scale: 1.16 }, { yPercent: 7, scale: 1.16 });
    drift('.image-stack__second', { y: 70 }, { y: -50 });
    drift('.cta-band__bg', { yPercent: -10 }, { yPercent: 10 });
    drift('.page-header__mark', { yPercent: -50, rotation: -8 }, { yPercent: -10, rotation: 8 }, 'top top');

    const signature = $('.site-footer__logo img');
    if (signature) gsap.from(signature, { scale: 0.8, autoAlpha: 0, duration: 1.8, scrollTrigger: onEnter(signature, 'top 95%') });

    /* 9. Process steps: the gold line draws as you scroll and each number lights up as it is reached */
    const steps = $('.steps');
    if (steps) {
        const items = $$('.steps__item', steps);
        gsap.matchMedia()
            .add('(min-width: 960px)', () => {
                gsap.fromTo(steps, { '--line': 0 }, {
                    '--line': 1, ease: 'none',
                    scrollTrigger: {
                        trigger: steps, start: 'top 80%', end: 'top 25%', scrub: 0.6,
                        onUpdate: (self) => items.forEach((item, i) => item.classList.toggle('is-lit', self.progress >= i / items.length)),
                    },
                });
            })
            .add('(max-width: 959px)', () => {
                items.forEach((item) => ScrollTrigger.create({ trigger: item, start: 'top 75%', toggleClass: { targets: item, className: 'is-lit' } }));
            });
    }

    /* 10. The marquee speeds up with scrolling and follows its direction */
    const marquee = $('.marquee__track')?.getAnimations?.()[0];
    if (marquee) {
        let direction = 1;
        let boost = 0;
        ScrollTrigger.create({
            onUpdate: (self) => {
                direction = self.direction;
                boost = Math.min(Math.abs(self.getVelocity()) / 300, 6);
            },
        });
        gsap.ticker.add(() => {
            boost *= 0.92;
            marquee.playbackRate += ((1 + boost) * direction - marquee.playbackRate) * 0.1;
        });
    }

    if (!finePointer) return;

    /* 11. Buttons lean gently towards the pointer */
    $$('.btn').forEach((btn) => {
        const x = gsap.quickTo(btn, 'x', { duration: 0.6, ease: 'power3' });
        const y = gsap.quickTo(btn, 'y', { duration: 0.6, ease: 'power3' });
        btn.addEventListener('pointermove', (e) => {
            const box = btn.getBoundingClientRect();
            x((e.clientX - box.left - box.width / 2) * 0.25);
            y((e.clientY - box.top - box.height / 2) * 0.35);
        });
        btn.addEventListener('pointerleave', () => { x(0); y(0); });
    });
})();
