/** The staff area: image picker, rich text editor, repeating fields and the inactivity sign-out. */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mediaPicker from './admin/media-picker';
import richText from './admin/rich-text';
import repeater from './admin/repeater';
import idleTimeout from './admin/idle-timeout';
import './admin/list-editor';
import './admin/drafts';

Alpine.plugin(focus);
Alpine.store('picker', mediaPicker);
Alpine.data('richText', richText);
Alpine.data('repeater', repeater);
Alpine.data('idleTimeout', idleTimeout);

import './admin/trash.js';

// <button data-confirm="Delete this?"> asks before the form is sent.
document.addEventListener('submit', (event) => {
    const message = event.submitter?.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

window.Alpine = Alpine;
Alpine.start();

// <form data-unsaved-warning> with an <a data-discard> Cancel link: asks before throwing away changes.
// The form's values are compared with how they were once the page had set itself up.
const snapshot = (form) => new URLSearchParams(new FormData(form)).toString();
window.addEventListener('load', () => {
    document.querySelectorAll('form[data-unsaved-warning]').forEach((form) => {
        form.dataset.original = snapshot(form);
    });
});
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-discard]');
    const form = link?.closest('form[data-unsaved-warning]');
    if (!form || form.dataset.original === undefined) return;
    if (snapshot(form) !== form.dataset.original && !window.confirm('Discard your changes? Nothing will be saved.')) {
        event.preventDefault();
    }
});

// Export buttons (<a data-export> or a <form data-export>): show "Preparing…" until the file starts
// downloading. The server echoes the token back as the export_token cookie when it starts sending.
const exportBusy = (button) => {
    const token = Math.random().toString(36).slice(2, 12) + Date.now().toString(36);
    const label = button.textContent;
    setTimeout(() => {
        button.textContent = 'Preparing…';
        button.setAttribute('aria-busy', 'true');
        button.classList.add('pointer-events-none', 'opacity-60');
    });
    const started = Date.now();
    const timer = setInterval(() => {
        if (document.cookie.includes(`export_token=${token}`) || Date.now() - started > 300000) {
            clearInterval(timer);
            button.textContent = label;
            button.removeAttribute('aria-busy');
            button.classList.remove('pointer-events-none', 'opacity-60');
        }
    }, 500);

    return token;
};
document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-export]');
    if (!link) return;
    const url = new URL(link.href);
    url.searchParams.set('token', exportBusy(link));
    link.href = url.toString();
});
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-export]');
    if (!form || !event.submitter) return;
    form.querySelector('input[name="token"]')?.remove();
    const input = Object.assign(document.createElement('input'), { type: 'hidden', name: 'token', value: exportBusy(event.submitter) });
    form.append(input);
});