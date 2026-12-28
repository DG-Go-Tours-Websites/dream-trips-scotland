/**
 * Drafts of unsaved changes, for the inactivity sign-out (see idle-timeout.js and RestoreDraft).
 * Only forms marked <form data-draft> take part: they are the ones that refill from old input.
 *
 * - The values are compared with how the form looked once the page had set itself up.
 * - Passwords and anything that looks like a key or token are never sent.
 * - Saving the form removes its draft, so it is not offered again.
 */
const SECRET = /pass|secret|token|api_?key|recovery|credential/i;
const SKIP = ['_token', '_method'];

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';
const pagePath = () => window.location.pathname + window.location.search;
const forms = () => [...document.querySelectorAll('form[data-draft]')];

/** The form's values as they would be sent, less anything secret. */
const values = (form) => [...new FormData(form).entries()].filter(
    ([name, value]) => typeof value === 'string' && !SKIP.includes(name) && !SECRET.test(name),
);
const snapshot = (form) => new URLSearchParams(values(form)).toString();

window.addEventListener('load', () => {
    forms().forEach((form) => {
        form.dataset.draftBase = snapshot(form);
    });
});

// Saving ends the draft. A cancelled submit (a "are you sure?" that was declined) keeps it.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.matches?.('form[data-draft]') || !form.dataset.draftUrl) return;
    const body = new FormData();
    body.append('_method', 'DELETE');
    body.append('_token', csrf());
    body.append('path', pagePath());
    body.append('beacon', '1');
    navigator.sendBeacon?.(form.dataset.draftUrl, body);
});

/** The first form with changes that are not saved, or null. */
const changed = () => forms().find((form) => form.dataset.draftBase !== undefined && snapshot(form) !== form.dataset.draftBase) ?? null;

/** Tell each marked form where drafts go (the address comes from the idle-timeout settings). */
export const useDraftUrl = (url) => forms().forEach((form) => { form.dataset.draftUrl = url; });

/** Save the page's unsaved changes as a draft. Resolves true if kept, false if there was nothing or it failed, or 'expired' if the server had already signed the person out. */
export const saveDraft = async (url) => {
    const form = changed();
    if (!form) return false;

    const body = new FormData();
    values(form).forEach(([name, value]) => body.append(name, value));
    body.append('path', pagePath());
    body.append('_token', csrf());
    try {
        const response = await fetch(url, {
            method: 'POST',
            body,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });

        if (response.status === 401 || response.status === 419) return 'expired';

        return response.ok;
    } catch {
        return false;
    }
};

/** The person is still here: drop the draft that was just saved. */
export const dropDraft = async (url) => {
    const body = new FormData();
    body.append('_method', 'DELETE');
    body.append('path', pagePath());
    body.append('_token', csrf());
    try {
        await fetch(url, {
            method: 'POST',
            body,
            credentials: 'same-origin',
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
    } catch {
        // A leftover draft is harmless: it can be discarded from the restored page.
    }
};
