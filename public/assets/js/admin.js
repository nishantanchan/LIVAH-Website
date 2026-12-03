/* LIVAH admin: off-canvas sidebar, delete confirmations and the drag-to-arrange lists. */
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
    /* Select boxes that load a new list as soon as they change */
    document.querySelectorAll('form[data-auto-submit] select').forEach((select) => {
        select.addEventListener('change', () => select.form.submit());
    });

    /* Arrange order: drag rows (mouse, finger or pen) or use the arrow buttons; the preview follows live */
    const arrange = document.querySelector('[data-arrange]');
    if (arrange) {
        const list = arrange.querySelector('[data-sort-list]');
        const preview = arrange.querySelector('[data-preview]');
        const status = arrange.querySelector('[data-sort-status]');
        const resetBtn = arrange.querySelector('[data-sort-reset]');
        const items = () => [...list.children];
        const original = items();
        let dirty = false;

        const el = (tag, className, text) => {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text) node.textContent = text;
            return node;
        };

        const renderPreview = () => {
            const type = preview.dataset.preview;
            const visible = items().filter((li) => li.dataset.hidden !== '1');
            preview.replaceChildren(...visible.map((li, i) => {
                const card = el('div', 'preview__item');
                const img = el('img', 'preview__img' + (li.dataset.placeholder === '1' ? ' is-placeholder' : ''));
                img.src = li.dataset.image;
                img.alt = '';
                const body = el('div', 'preview__body');
                if (type === 'collections') body.append(el('span', 'preview__num', String(i + 1).padStart(2, '0')));
                if (type === 'products' && li.dataset.sku) body.append(el('span', 'preview__sku', li.dataset.sku));
                body.append(el('span', 'preview__name', li.dataset.name));
                card.append(img, body);
                return card;
            }));
            if (!visible.length) preview.append(el('p', 'muted', 'All items here are hidden on the website.'));
        };

        const refresh = (moved) => {
            items().forEach((li, i) => {
                li.querySelector('.sort-item__num').textContent = String(i + 1).padStart(2, '0');
                li.querySelector('[data-move="-1"]').disabled = i === 0;
                li.querySelector('[data-move="1"]').disabled = i === items().length - 1;
            });
            dirty = items().some((li, i) => li !== original[i]);
            resetBtn.disabled = !dirty;
            status.textContent = dirty ? 'Unsaved changes: click “Save order” to publish them.' : '';
            renderPreview();
            if (moved) {
                moved.classList.remove('is-moved');
                void moved.offsetWidth; // restart the highlight animation
                moved.classList.add('is-moved');
            }
        };

        // Arrow buttons (also the keyboard-friendly way)
        list.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-move]');
            if (!btn) return;
            const li = btn.closest('.sort-item');
            if (btn.dataset.move === '-1' && li.previousElementSibling) list.insertBefore(li, li.previousElementSibling);
            if (btn.dataset.move === '1' && li.nextElementSibling) list.insertBefore(li.nextElementSibling, li);
            refresh(li);
            const again = li.querySelector(`[data-move="${btn.dataset.move}"]`);
            (again.disabled ? li.querySelector('[data-move]:not(:disabled)') : again)?.focus();
        });

        // Dragging: the row follows the pointer and the others make room
        let drag = null;
        list.addEventListener('pointerdown', (e) => {
            const li = e.target.closest('.sort-item');
            if (!li || e.button !== 0 || e.target.closest('button')) return;
            // On touch screens only the handle drags, so the page can still be scrolled with a finger.
            if (e.pointerType !== 'mouse' && !e.target.closest('[data-sort-handle]')) return;
            e.preventDefault();
            const box = li.getBoundingClientRect();
            drag = { li, pointerId: e.pointerId, offset: e.clientY - box.top };
            li.classList.add('is-dragging');
            list.classList.add('is-sorting');
        });

        const move = (e) => {
            if (!drag || e.pointerId !== drag.pointerId) return;
            const { li } = drag;
            // Put the row before the first other row whose middle is below the pointer
            const after = items().find((other) => {
                if (other === li) return false;
                const r = other.getBoundingClientRect();
                return e.clientY < r.top + r.height / 2;
            });
            if (after !== li.nextElementSibling && after !== li) {
                if (after) list.insertBefore(li, after); else list.append(li);
                refresh();
            }
            const natural = li.getBoundingClientRect().top - (parseFloat(li.style.translate) || 0);
            li.style.translate = `0 ${e.clientY - drag.offset - natural}px`;
            // Scroll the page when dragging near the top or bottom edge
            if (e.clientY < 90) window.scrollBy(0, -14);
            else if (e.clientY > window.innerHeight - 110) window.scrollBy(0, 14);
        };
        const end = (e) => {
            if (!drag || e.pointerId !== drag.pointerId) return;
            const { li } = drag;
            li.classList.remove('is-dragging');
            li.style.translate = '';
            list.classList.remove('is-sorting');
            drag = null;
            refresh(li);
        };
        // Listen on the whole page: the row is moved around in the list while it is being dragged.
        document.addEventListener('pointermove', move);
        document.addEventListener('pointerup', end);
        document.addEventListener('pointercancel', end);

        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            list.append(...original);
            refresh();
        });

        let saving = false;
        arrange.addEventListener('submit', () => { saving = true; });
        window.addEventListener('beforeunload', (e) => {
            if (dirty && !saving) { e.preventDefault(); e.returnValue = ''; }
        });

        refresh();
    }
    /* Buttons that ask before doing something big */
    document.querySelectorAll('[data-confirm-click]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            if (!window.confirm(btn.dataset.confirmClick)) e.preventDefault();
        });
    });

    /* Email editors: insert placeholders, simple formatting, live preview and test emails */
    const postForm = (url, data) => fetch(url, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json' } })
        .then((r) => { if (!r.ok) throw new Error(String(r.status)); return r.json(); });
    const adminBase = (document.querySelector('.sidebar__brand')?.getAttribute('href') || '/admin').replace(/\/$/, '');

    document.querySelectorAll('[data-mail-editor]').forEach((editor) => {
        const form = editor.closest('form');
        const subject = editor.querySelector('[data-mail-subject]');
        const body = editor.querySelector('[data-mail-body]');
        const frame = editor.querySelector('[data-preview-frame]');
        const subjectOut = editor.querySelector('[data-preview-subject]');
        const who = editor.querySelector('[data-preview-who]');
        const unknownOut = editor.querySelector('[data-mail-unknown]');
        const context = editor.dataset.context;
        let lastField = body;
        [subject, body].forEach((f) => f.addEventListener('focus', () => { lastField = f; }));

        const insert = (before, after = '', placeholder = '') => {
            const f = lastField;
            const start = f.selectionStart ?? f.value.length;
            const end = f.selectionEnd ?? f.value.length;
            const selected = f.value.slice(start, end) || placeholder;
            f.value = f.value.slice(0, start) + before + selected + after + f.value.slice(end);
            const cursor = start + before.length + selected.length;
            f.focus();
            f.setSelectionRange(selected === placeholder ? start + before.length : cursor + after.length, cursor);
            f.dispatchEvent(new Event('input', { bubbles: true }));
        };
        const lineStart = () => {
            const f = lastField;
            const pos = f.selectionStart ?? 0;
            return pos === 0 || f.value[pos - 1] === '\n' ? '' : '\n\n';
        };

        editor.querySelectorAll('[data-insert]').forEach((chip) => chip.addEventListener('click', () => insert(chip.dataset.insert)));
        editor.querySelectorAll('[data-wrap]').forEach((btn) => btn.addEventListener('click', () => {
            lastField = body;
            insert(btn.dataset.wrap, btn.dataset.wrap, 'text');
        }));
        editor.querySelectorAll('[data-format]').forEach((btn) => btn.addEventListener('click', () => {
            lastField = body;
            const kind = btn.dataset.format;
            if (kind === 'heading') insert(lineStart() + '## ', '', 'Heading');
            if (kind === 'list') insert(lineStart() + '- ', '\n- ', 'First point');
            if (kind === 'link') insert('[', '](https://livahhospitality.com)', 'link text');
            if (kind === 'button') insert(lineStart() + '[button: ', '](https://livahhospitality.com/collections)\n', 'View collections');
        }));

        const formData = () => {
            const fd = new FormData(form);
            fd.set('context', context);
            fd.set('subject', subject.value);
            fd.set('body', body.value);
            return fd;
        };

        let timer = null;
        let busy = false;
        let again = false;
        const refresh = () => {
            if (busy) { again = true; return; }
            busy = true;
            postForm(adminBase + '/email/preview', formData()).then((res) => {
                subjectOut.textContent = res.subject || '(no subject)';
                who.textContent = res.who || '';
                frame.src = res.frame;
                unknownOut.hidden = !res.unknown.length;
                unknownOut.textContent = res.unknown.length ? 'Not recognised: ' + res.unknown.map((k) => '{{' + k + '}}').join(', ') + '. Check the spelling.' : '';
                if (typeof res.count === 'number') document.dispatchEvent(new CustomEvent('mail:count', { detail: res.count }));
            }).catch(() => { who.textContent = 'Preview not available right now.'; })
              .finally(() => { busy = false; if (again) { again = false; refresh(); } });
        };
        const schedule = () => { clearTimeout(timer); timer = setTimeout(refresh, 500); };
        subject.addEventListener('input', schedule);
        body.addEventListener('input', schedule);
        if (context === 'campaign') form.querySelector('[data-audience]')?.addEventListener('input', schedule);
        if (context === 'campaign') form.querySelector('[data-audience]')?.addEventListener('change', schedule);
        refresh();

        const testBtn = editor.querySelector('[data-test-send]');
        const testTo = editor.querySelector('[data-test-to]');
        const testStatus = editor.querySelector('[data-test-status]');
        testBtn.addEventListener('click', () => {
            const fd = formData();
            fd.set('to', testTo.value);
            testBtn.disabled = true;
            testStatus.textContent = 'Sending…';
            postForm(adminBase + '/email/test', fd)
                .then((res) => { testStatus.textContent = res.message; testStatus.classList.toggle('is-error', !res.ok); })
                .catch(() => { testStatus.textContent = 'Could not send the test. Please try again.'; testStatus.classList.add('is-error'); })
                .finally(() => { testBtn.disabled = false; });
        });
    });

    /* New message: show how many people it will go to */
    const countOut = document.querySelector('[data-recipient-count]');
    const sendBtn = document.querySelector('[data-send-button]');
    if (countOut && sendBtn) {
        document.addEventListener('mail:count', (e) => {
            const n = e.detail;
            countOut.textContent = n === 1 ? 'Goes to 1 person' : `Goes to ${n} people`;
            sendBtn.textContent = n ? `Send to ${n} ${n === 1 ? 'person' : 'people'}` : 'Nobody to send to';
            sendBtn.disabled = n === 0;
            sendBtn.dataset.confirmClick = `Send this message to ${n} ${n === 1 ? 'person' : 'people'} now?`;
        });
    }

    /* Sending a message: send in small batches while the page is open */
    const campaign = document.querySelector('[data-campaign]');
    if (campaign) {
        const bar = campaign.querySelector('[data-progress-bar]');
        const note = campaign.querySelector('[data-campaign-note]');
        const statusOut = campaign.querySelector('[data-campaign-status]');
        const setBar = (pct) => { bar.style.width = pct + '%'; bar.parentElement.setAttribute('aria-valuenow', String(pct)); };
        setBar(Number(bar.dataset.pct) || 0);

        if (campaign.dataset.status === 'sending') {
            const token = campaign.querySelector('input[name="_token"]').value;
            let failures = 0;
            const step = () => {
                const fd = new FormData();
                fd.set('_token', token);
                postForm(campaign.dataset.batchUrl, fd).then((p) => {
                    failures = 0;
                    ['sent', 'failed', 'skipped'].forEach((k) => { campaign.querySelector(`[data-count="${k}"]`).textContent = p[k]; });
                    campaign.querySelector('[data-count="pending"]').textContent = p.pending + p.sending;
                    setBar(p.total ? Math.round((p.sent + p.failed + p.skipped) / p.total * 100) : 100);
                    if (p.limit) {
                        note.textContent = 'Today’s sending limit is reached. Come back tomorrow and click “Continue sending”, or raise the limit under Sending setup.';
                        statusOut.textContent = 'Waiting for limit';
                        return;
                    }
                    if (p.done || p.stopped) {
                        note.textContent = p.done ? 'All done. You can close this page.' : 'Sending is paused.';
                        statusOut.textContent = p.done ? 'Finished' : 'Paused';
                        if (p.done) setTimeout(() => window.location.reload(), 1200);
                        return;
                    }
                    setTimeout(step, 1500);
                }).catch(() => {
                    failures += 1;
                    note.textContent = 'Connection problem, trying again…';
                    if (failures < 20) setTimeout(step, 5000);
                    else note.textContent = 'Sending stopped because of connection problems. Refresh the page to continue.';
                });
            };
            step();
        }
    }
    /* "Show the password" tick boxes */
    document.querySelectorAll('[data-show-password]').forEach((box) => {
        const input = document.getElementById(box.dataset.showPassword);
        if (input) box.addEventListener('change', () => { input.type = box.checked ? 'text' : 'password'; });
    });
})();
