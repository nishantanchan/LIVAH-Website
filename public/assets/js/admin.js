/* LIVAH admin: off-canvas sidebar and delete confirmations. */
(() => {
    'use strict';

    const toggle = document.querySelector('[data-sidebar-toggle]');
    if (toggle) {
        const setOpen = (open) => {
            document.body.classList.toggle('sidebar-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', (e) => {
            e.stopPropagation();
            setOpen(!document.body.classList.contains('sidebar-open'));
        });
        document.addEventListener('click', (e) => {
            if (document.body.classList.contains('sidebar-open') && !e.target.closest('[data-sidebar]')) setOpen(false);
        });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirm)) e.preventDefault();
        });
    });
})();
