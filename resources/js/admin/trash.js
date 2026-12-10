/** Trash page: confirm "delete permanently" with a passkey instead of typing the password. */
import { assertionAnswer, passkeyMessage, post, toBytes } from './webauthn.js';

const list = document.querySelector('[data-purge-list]');

list?.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-purge-passkey]');
    if (!button) return;

    const form = button.closest('form');
    const message = form.querySelector('[data-purge-message]');
    message.hidden = true;

    try {
        if (!window.confirm('Delete this item for good? This cannot be undone.')) return;

        const response = await post(list.dataset.options);
        if (!response.ok) throw new Error('Could not start. Reload the page and try again.');

        const options = await response.json();
        options.challenge = toBytes(options.challenge);
        const credential = await navigator.credentials.get({ publicKey: options });

        form.elements.credential.value = JSON.stringify(assertionAnswer(credential));
        form.submit();
    } catch (e) {
        message.textContent = passkeyMessage(e, 'The passkey could not be used.');
        message.hidden = false;
    }
});
