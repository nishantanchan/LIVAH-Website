/* LIVAH public site: header, mobile navigation, quantity steppers, gallery and lightbox.
   Scroll animations live in motion.js. */
(() => {
    'use strict';

    const body = document.body;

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
            document.dispatchEvent(new CustomEvent('nav:toggle', { detail: open }));
        };
        toggle.addEventListener('click', () => setOpen(!body.classList.contains('nav-open')));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
        window.matchMedia('(min-width: 960px)').addEventListener('change', () => setOpen(false));
    }

    /* Homepage slideshow: a new photo every 10 seconds (not for visitors who prefer reduced motion) */
    const slides = [...document.querySelectorAll('[data-hero-slide]')];
    if (slides.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        let currentSlide = 0;
        // Resolve once a slide's photo is downloaded and decoded, so the crossfade never shows a half-loaded image.
        const ready = (slide) => {
            const img = slide.querySelector('img');
            const loaded = img.complete ? Promise.resolve() : new Promise((r) => { img.addEventListener('load', r, { once: true }); img.addEventListener('error', r, { once: true }); });
            return loaded.then(() => (img.decode ? img.decode() : null)).catch(() => {});
        };
        const next = () => {
            const upcoming = (currentSlide + 1) % slides.length;
            const swap = () => {
                if (!document.hidden) {
                    slides[currentSlide].classList.remove('is-active');
                    currentSlide = upcoming;
                    slides[currentSlide].classList.add('is-active');
                }
                setTimeout(next, 10000);
            };
            ready(slides[upcoming]).then(() => requestAnimationFrame(swap));
        };
        setTimeout(next, 13000); // the first photo also covers the ~3 s logo intro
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

    /* Floating contact button: a small welcome card that is open whenever a page loads */
    const fab = document.querySelector('[data-contact-fab]');
    if (fab) {
        const card = fab.querySelector('.contact-fab__card');
        const toggleBtn = fab.querySelector('[data-contact-fab-toggle]');
        const setCard = (open) => {
            card.hidden = !open;
            fab.classList.toggle('is-open', open);
            toggleBtn.setAttribute('aria-expanded', String(open));
            toggleBtn.setAttribute('aria-label', open ? 'Close contact options' : 'Contact us');
        };
        toggleBtn.addEventListener('click', () => setCard(card.hidden));
        fab.querySelector('[data-contact-fab-close]').addEventListener('click', () => { setCard(false); toggleBtn.focus(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !card.hidden) { setCard(false); toggleBtn.focus(); } });
        document.addEventListener('click', (e) => { if (!card.hidden && !fab.contains(e.target)) setCard(false); });

        // Shown open on every page load; visitors can close it with the X, Escape or a click elsewhere.
        setCard(true);
    }

    /* Enquiry forms: one click only. The button locks and says "Sending…" so it can't be pressed twice. */
    document.querySelectorAll('form').forEach((form) => {
        if (!form.querySelector('input[name="website"]')) return; // only the enquiry forms have this hidden field
        form.addEventListener('submit', (e) => {
            if (form.dataset.sending === '1') { e.preventDefault(); return; }
            form.dataset.sending = '1';
            form.querySelectorAll('button[type="submit"]').forEach((btn) => {
                btn.disabled = true;
                btn.classList.add('is-sending');
                btn.setAttribute('aria-busy', 'true');
                btn.dataset.label = btn.innerHTML;
                btn.innerHTML = '<span class="btn-spinner" aria-hidden="true"></span>Sending…';
            });
        });
        // Coming back with the browser's Back button: unlock again
        window.addEventListener('pageshow', (e) => {
            if (!e.persisted) return;
            form.dataset.sending = '';
            form.querySelectorAll('button[type="submit"]').forEach((btn) => {
                btn.disabled = false;
                btn.classList.remove('is-sending');
                btn.removeAttribute('aria-busy');
                if (btn.dataset.label) btn.innerHTML = btn.dataset.label;
            });
        });
    });

    /* Phone fields: turn the plain country-code <select> into a searchable list (flag, country, +code) */
    document.querySelectorAll('[data-country-select]').forEach((select, n) => {
        const make = (tag, className, attrs = {}) => {
            const node = document.createElement(tag);
            if (className) node.className = className;
            Object.entries(attrs).forEach(([k, v]) => node.setAttribute(k, v));
            return node;
        };
        const placeholder = select.querySelector('option[value=""]')?.textContent || 'Select country';
        const countries = [...select.options].filter((o) => o.value).map((o) => ({
            value: o.value, flag: o.dataset.flag, name: o.dataset.name, code: o.dataset.code,
            search: `${o.dataset.name} ${o.value}`.toLowerCase(),
        }));
        const listId = `country-list-${n}`;

        const picker = make('div', 'country-picker');
        const button = make('button', 'country-picker__button', { type: 'button', 'aria-haspopup': 'listbox', 'aria-expanded': 'false' });
        const flag = make('span', 'country-picker__flag', { 'aria-hidden': 'true' });
        const code = make('span', 'country-picker__code');
        button.append(flag, code);
        const panel = make('div', 'country-picker__panel', { 'data-lenis-prevent': '' });
        panel.hidden = true;
        const search = make('input', 'country-picker__search', {
            type: 'search', placeholder: 'Search country or code', 'aria-label': 'Search country or code',
            role: 'combobox', 'aria-controls': listId, 'aria-expanded': 'true', 'aria-autocomplete': 'list', autocomplete: 'off',
        });
        const list = make('ul', 'country-picker__list', { id: listId, role: 'listbox', 'aria-label': 'Countries' });
        panel.append(search, list);
        picker.append(button, panel);
        select.before(picker);
        select.classList.add('visually-hidden');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        let shown = [];
        let active = 0;
        const showSelected = () => {
            const c = countries.find((x) => x.value === select.value);
            flag.textContent = c ? c.flag : '';
            flag.hidden = !c;
            code.textContent = c ? c.code : placeholder;
            button.classList.toggle('is-empty', !c);
            button.setAttribute('aria-label', c ? `Country code: ${c.name} ${c.code}` : placeholder);
        };
        const highlight = (i) => {
            const items = list.children;
            if (!shown.length) return;
            active = (i + shown.length) % shown.length;
            [...items].forEach((li, j) => li.classList.toggle('is-active', j === active));
            search.setAttribute('aria-activedescendant', items[active].id);
            items[active].scrollIntoView({ block: 'nearest' });
        };
        const render = () => {
            const q = search.value.trim().toLowerCase().replace(/^\+/, '');
            const byCode = /^\d+$/.test(q);
            shown = countries.filter((c) => !q || (byCode ? c.code.slice(1).startsWith(q) : c.search.includes(q)));
            if (q && !byCode) {
                // Names that start with the search come first: "ind" → India before British Indian Ocean Territory
                const starts = (c) => (c.name.toLowerCase().startsWith(q) || c.value.toLowerCase() === q ? 0 : 1);
                shown.sort((x, y) => starts(x) - starts(y));
            }
            list.replaceChildren(...shown.map((c, j) => {
                const li = make('li', 'country-picker__option', { role: 'option', id: `${listId}-${c.value}`, 'aria-selected': String(c.value === select.value) });
                const f = make('span', 'country-picker__flag', { 'aria-hidden': 'true' }); f.textContent = c.flag;
                const name = make('span', 'country-picker__name'); name.textContent = c.name;
                const dial = make('span', 'country-picker__dial'); dial.textContent = c.code;
                li.append(f, name, dial);
                li.addEventListener('mousedown', (e) => e.preventDefault());
                li.addEventListener('click', () => choose(c.value));
                li.addEventListener('mousemove', () => { if (active !== j) highlight(j); });
                return li;
            }));
            if (!shown.length) {
                const empty = make('li', 'country-picker__empty'); empty.textContent = 'No country found';
                list.append(empty);
                search.removeAttribute('aria-activedescendant');
                return;
            }
            highlight(Math.max(0, shown.findIndex((c) => c.value === select.value)));
        };
        const open = () => {
            panel.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            picker.classList.add('is-open');
            search.value = '';
            render();
            search.focus();
        };
        const close = (focusButton = true) => {
            if (panel.hidden) return;
            panel.hidden = true;
            button.setAttribute('aria-expanded', 'false');
            picker.classList.remove('is-open');
            if (focusButton) button.focus();
        };
        const choose = (value) => {
            select.value = value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            showSelected();
            close(false);
            document.getElementById(select.id.replace('-country', ''))?.focus();
        };

        button.addEventListener('click', () => (panel.hidden ? open() : close()));
        button.addEventListener('keydown', (e) => { if (e.key === 'ArrowDown') { e.preventDefault(); open(); } });
        search.addEventListener('input', render);
        search.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') { e.preventDefault(); highlight(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); highlight(active - 1); }
            else if (e.key === 'Enter') { e.preventDefault(); if (shown[active]) choose(shown[active].value); }
            else if (e.key === 'Escape') { e.preventDefault(); close(); }
            else if (e.key === 'Tab') close(false);
        });
        document.addEventListener('click', (e) => { if (!picker.contains(e.target)) close(false); });
        showSelected();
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
