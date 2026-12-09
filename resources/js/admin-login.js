/** The sign-in screens: show/hide the password, the authenticator/recovery switch, passkey sign-in, and no double submits. */

import { assertionAnswer, passkeyMessage, post, toBytes } from './admin/webauthn';

// --- Show / hide the password ---
const field = document.getElementById('password');
const toggle = document.getElementById('toggle-password');
toggle?.addEventListener('click', () => {
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(show));
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    toggle.querySelector('[data-eye]').classList.toggle('hidden', show);
    toggle.querySelector('[data-eye-off]').classList.toggle('hidden', !show);
    field.focus();
});

// --- Authenticator code or recovery code ---
const twoFactor = document.querySelector('[data-two-factor]');
if (twoFactor) {
    const show = (which) => {
        twoFactor.querySelectorAll('[data-show]').forEach((el) => el.classList.toggle('hidden', el.dataset.show !== which));
        twoFactor.querySelector('#code').disabled = which !== 'code';
        twoFactor.querySelector('#recovery_code').disabled = which !== 'recovery';
        twoFactor.querySelector(which === 'code' ? '#code' : '#recovery_code').focus();
    };
    twoFactor.querySelectorAll('[data-switch]').forEach((button) => button.addEventListener('click', () => show(button.dataset.switch)));
    if (twoFactor.dataset.recovery === '1') show('recovery');
}

// --- No double submits ---
document.querySelector('form[data-login]')?.addEventListener('submit', (event) => {
    const button = event.currentTarget.querySelector('button[type="submit"]');
    // Changed after the form has been read, so nothing is lost.
    setTimeout(() => {
        button.disabled = true;
        button.querySelector('[data-label]').textContent = 'Signing in…';
    });
});

// Back/forward cache: never leave a button stuck on "Signing in…".
window.addEventListener('pageshow', (event) => {
    const button = document.querySelector('form[data-login] button[type="submit"]');
    if (event.persisted && button) {
        button.disabled = false;
        button.querySelector('[data-label]').textContent = button.dataset.original ?? 'Sign in';
    }
});

// --- Passkey sign-in ---
const passkeyBox = document.querySelector('[data-passkey-box]');
if (passkeyBox && window.PublicKeyCredential) {
    passkeyBox.hidden = false;
    const button = document.getElementById('passkey-login');
    const error = document.getElementById('passkey-error');

    button.addEventListener('click', async () => {
        error.classList.add('hidden');
        button.disabled = true;
        button.querySelector('[data-label]').textContent = 'Waiting for your device…';
        try {
            const options = await (await post(button.dataset.options)).json();
            const credential = await navigator.credentials.get({
                publicKey: { challenge: toBytes(options.challenge), rpId: options.rpId, timeout: options.timeout, userVerification: options.userVerification, allowCredentials: [] },
            });
            const result = await post(button.dataset.login, {
                credential: JSON.stringify(assertionAnswer(credential)),
                remember: document.querySelector('input[name="remember"]')?.checked,
            });
            const data = await result.json();
            if (!result.ok) throw new Error(data.message ?? 'That passkey was not accepted.');
            window.location.href = data.redirect;
        } catch (e) {
            error.textContent = passkeyMessage(e, 'Passkey sign-in did not work.');
            error.classList.remove('hidden');
            button.disabled = false;
            button.querySelector('[data-label]').textContent = 'Sign in with a passkey';
        }
    });
}
