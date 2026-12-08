/** The staff area: image picker, rich text editor and repeating fields. */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import mediaPicker from './admin/media-picker';
import richText from './admin/rich-text';
import repeater from './admin/repeater';
import './admin/list-editor';

Alpine.plugin(focus);
Alpine.store('picker', mediaPicker);
Alpine.data('richText', richText);
Alpine.data('repeater', repeater);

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
