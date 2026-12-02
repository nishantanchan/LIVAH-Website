/* LIVAH public site: header, mobile navigation, scroll animations, counters, quantity steppers, gallery and lightbox. */
(() => {
    'use strict';

    const body = document.body;
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Header: frosted once scrolled, hidden while scrolling down, back as soon as you scroll up */
    let lastY = window.scrollY;
    const onScroll = () => {
        const y = window.scrollY;
        body.classList.toggle('is-scrolled', y > 40);
        body.classList.toggle('header-hidden', y > 400 && y > lastY);
        lastY = y;
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Mobile navigation */
    const toggle = document.querySelector('[data-nav-toggle]');
    if (toggle) {
        const setOpen = (open) => {
            body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        };
        toggle.addEventListener('click', () => setOpen(!body.classList.contains('nav-open')));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
        window.matchMedia('(min-width: 960px)').addEventListener('change', () => setOpen(false));
    }

    /* Counters count up from zero when they come into view */
    const countUp = (el) => {
        const target = Number(el.dataset.count) || 0;
        const start = performance.now();
        const duration = 1600;
        const frame = (now) => {
            const t = Math.min(1, (now - start) / duration);
            el.textContent = String(Math.round(target * (1 - Math.pow(1 - t, 3))));
            if (t < 1) requestAnimationFrame(frame);
        };
        requestAnimationFrame(frame);
    };

    /* Scroll reveal. Only elements below the fold are hidden, so nothing flickers on load and
       everything stays visible without JavaScript. */
    if ('IntersectionObserver' in window && !reduceMotion) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                el.classList.add('is-visible');
                el.querySelectorAll('[data-count]').forEach(countUp);
                observer.unobserve(el);
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });

        const belowFold = (el) => el.getBoundingClientRect().top > window.innerHeight * 0.92;
        const watch = (el, delay = 0) => {
            el.classList.add('reveal');
            if (delay) el.style.setProperty('--d', `${delay}ms`);
            observer.observe(el);
        };

        document.querySelectorAll('[data-reveal]').forEach((el) => { if (belowFold(el)) watch(el); });
        document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
            if (!belowFold(group)) return;
            group.classList.add('is-pending');
            observer.observe(group);
            [...group.children].forEach((child, i) => watch(child, (i % 4) * 110));
        });
    }

    /* Gentle parallax on the hero photo */
    const parallax = document.querySelector('[data-parallax]');
    if (parallax && !reduceMotion) {
        let ticking = false;
        window.addEventListener('scroll', () => {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(() => {
                const y = Math.min(window.scrollY, window.innerHeight);
                parallax.style.transform = `translate3d(0, ${y * 0.25}px, 0)`;
                ticking = false;
            });
        }, { passive: true });
    }

    /* Quantity steppers */
    document.querySelectorAll('[data-qty]').forEach((wrap) => {
        const input = wrap.querySelector('input');
        wrap.querySelectorAll('[data-qty-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const min = Number(input.min) || 1;
                const max = Number(input.max) || Infinity;
                const next = (Number(input.value) || min) + Number(btn.dataset.qtyStep);
                input.value = String(Math.min(max, Math.max(min, next)));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    });

    /* Product gallery + lightbox */
    const gallery = document.querySelector('[data-gallery]');
    if (!gallery) return;

    const main = gallery.querySelector('[data-gallery-main]');
    const thumbs = [...gallery.querySelectorAll('[data-gallery-thumb]')];
    const sources = thumbs.length ? thumbs.map((t) => t.dataset.src) : (main ? [main.src] : []);
    const lightbox = document.querySelector('[data-lightbox]');
    const lightboxImage = lightbox ? lightbox.querySelector('[data-lightbox-image]') : null;
    let current = 0;

    const show = (index) => {
        current = (index + sources.length) % sources.length;
        if (main) {
            main.src = sources[current];
            main.getAnimations?.().forEach((a) => { a.cancel(); a.play(); });
        }
        thumbs.forEach((t, i) => {
            t.classList.toggle('is-active', i === current);
            if (i === current) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current');
        });
        if (lightboxImage) lightboxImage.src = sources[current];
    };

    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => show(i)));

    if (lightbox && typeof lightbox.showModal === 'function') {
        gallery.querySelector('[data-lightbox-open]')?.addEventListener('click', () => {
            lightboxImage.src = sources[current];
            lightbox.showModal();
        });
        lightbox.querySelector('[data-lightbox-close]').addEventListener('click', () => lightbox.close());
        lightbox.querySelectorAll('[data-lightbox-step]').forEach((btn) => {
            btn.addEventListener('click', () => show(current + Number(btn.dataset.lightboxStep)));
        });
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lightbox.close(); });
        lightbox.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') show(current + 1);
            if (e.key === 'ArrowLeft') show(current - 1);
        });

        /* Swipe between images on touch screens */
        let startX = null;
        lightbox.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        lightbox.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
            startX = null;
        });
    }
})();
