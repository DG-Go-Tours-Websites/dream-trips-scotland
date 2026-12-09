/** "My account": adding a passkey. The password is asked first; the browser then makes the key. */
import { attestationAnswer, passkeyMessage, post, toBytes } from './admin/webauthn.js';

const form = document.querySelector('[data-passkey-form]');

if (form && window.PublicKeyCredential) {
    form.hidden = false;
    document.querySelector('[data-passkey-unsupported]')?.setAttribute('hidden', '');

    const message = form.querySelector('[data-passkey-message]');
    const button = form.querySelector('button[type="submit"]');
    const say = (text) => { message.textContent = text; message.hidden = !text; };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        say('');
        button.disabled = true;

        try {
            const optionsResponse = await post(form.dataset.options, { password: form.elements.password.value });
            if (!optionsResponse.ok) {
                throw new Error(optionsResponse.status === 422 ? 'That password is not correct.' : 'Could not start. Please reload the page and try again.');
            }

            const options = await optionsResponse.json();
            options.challenge = toBytes(options.challenge);
            options.user.id = toBytes(options.user.id);
            options.excludeCredentials = (options.excludeCredentials ?? []).map((c) => ({ ...c, id: toBytes(c.id) }));

            const credential = await navigator.credentials.create({ publicKey: options });
            const saved = await post(form.dataset.store, {
                name: form.elements.name.value,
                credential: JSON.stringify(attestationAnswer(credential)),
            });
            const result = await saved.json().catch(() => ({}));
            if (!saved.ok) {
                throw new Error(result.message || 'The passkey could not be saved.');
            }
            window.location.href = result.redirect;
        } catch (e) {
            say(passkeyMessage(e, 'The passkey could not be added.'));
            button.disabled = false;
        }
    });
}
