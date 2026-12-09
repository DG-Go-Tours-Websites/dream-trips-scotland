/** Shared by the sign-in screen and the account page: passkey (WebAuthn) helpers. */

export const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

/** base64url text -> bytes */
export const toBytes = (text) => Uint8Array.from(atob(text.replace(/-/g, '+').replace(/_/g, '/').padEnd(Math.ceil(text.length / 4) * 4, '=')), (c) => c.charCodeAt(0));

/** bytes -> base64url text */
export const toText = (buffer) => btoa(String.fromCharCode(...new Uint8Array(buffer))).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');

export const post = (url, body) => fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
    body: JSON.stringify(body ?? {}),
});

/** The browser's answer to navigator.credentials.get(), in the shape the server reads. */
export const assertionAnswer = (credential) => ({
    id: credential.id,
    rawId: toText(credential.rawId),
    type: credential.type,
    response: {
        clientDataJSON: toText(credential.response.clientDataJSON),
        authenticatorData: toText(credential.response.authenticatorData),
        signature: toText(credential.response.signature),
        userHandle: credential.response.userHandle ? toText(credential.response.userHandle) : null,
    },
});

/** The browser's answer to navigator.credentials.create(). */
export const attestationAnswer = (credential) => ({
    id: credential.id,
    rawId: toText(credential.rawId),
    type: credential.type,
    response: {
        clientDataJSON: toText(credential.response.clientDataJSON),
        attestationObject: toText(credential.response.attestationObject),
        transports: credential.response.getTransports?.() ?? [],
    },
});

/** A friendly message for the errors a passkey prompt can throw. */
export const passkeyMessage = (e, fallback) => (e.name === 'NotAllowedError' ? 'The passkey prompt was closed or timed out. Try again.' : (e.message || fallback));
