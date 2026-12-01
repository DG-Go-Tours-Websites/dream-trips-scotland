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
