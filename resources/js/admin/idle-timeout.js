/**
 * Automatic sign-out after inactivity, for the staff area. The server decides (EnforceIdleTimeout);
 * this only helps: it counts the idle time, warns shortly before the end with a "Stay signed in"
 * button, and sends the person to the sign-in page when the time is up.
 *
 * - Activity (mouse, keys, scrolling, touch) is shared between tabs through localStorage, so a busy
 *   tab keeps the others signed in. While the warning is open, only its buttons count.
 * - While someone is active a keep-alive is sent (at most every 30 seconds), so typing into a long
 *   form never times out. The server's idle time can therefore never be shorter than this page's.
 * - Idle time is measured with the clock, not a counter, so a laptop that slept is signed out on waking.
 * - When the warning opens, changes not yet saved in the page's form are kept as a draft on the server
 *   (drafts.js). After signing in again the person returns to that page with them restored; choosing
 *   "Stay signed in" drops the draft.
 */
import { saveDraft, dropDraft, useDraftUrl } from './drafts';

const SHARED_KEY = 'dts_admin_activity';
const PING_EVERY = 30000;

export default ({ timeout, warn, keepAliveUrl, statusUrl, loginUrl, draftUrl }) => ({
    open: false,
    ended: false,
    left: warn,
    lastActivity: Date.now(),
    lastPing: Date.now(),
    lastWrite: 0,
    busy: false,
    saved: false, // changes were kept as a draft
    saving: null, // the draft being saved
    gone: false, // on the way to the sign-in page

    init() {
        const activity = () => this.activity();
        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'wheel'].forEach((name) =>
            window.addEventListener(name, activity, { passive: true, capture: true }));

        // Another tab was used, or chose to stay signed in.
        window.addEventListener('storage', (event) => {
            if (event.key !== SHARED_KEY || this.ended) return;
            this.lastActivity = Math.max(this.lastActivity, Number(event.newValue) || 0);
            this.check();
        });

        // A sleeping laptop stops timers: look again the moment the tab is back.
        document.addEventListener('visibilitychange', () => document.visibilityState === 'visible' && this.check());
        window.addEventListener('pageshow', () => this.check());

        useDraftUrl(draftUrl);
        this.store(this.lastActivity);
        setInterval(() => this.check(), 1000);
    },

    /** Milliseconds without activity in any tab. */
    idle() {
        const shared = Number(localStorage.getItem(SHARED_KEY)) || 0;

        return Date.now() - Math.max(this.lastActivity, shared);
    },

    store(time) {
        try {
            localStorage.setItem(SHARED_KEY, String(time));
        } catch {
            // Storage blocked: this tab still keeps its own time.
        }
    },

    activity() {
        // Once the warning is up (or time is up), a stray mouse movement must not cancel it.
        if (this.open || this.ended || this.idle() >= (timeout - warn) * 1000) return;

        const now = Date.now();
        this.lastActivity = now;
        if (now - this.lastWrite > 1000) {
            this.lastWrite = now;
            this.store(now);
        }
        if (now - this.lastPing > PING_EVERY) this.ping();
    },

    check() {
        if (this.ended) return;
        const idle = this.idle();

        if (idle >= timeout * 1000) return this.end();

        if (idle >= (timeout - warn) * 1000) {
            this.left = Math.max(1, Math.ceil((timeout * 1000 - idle) / 1000));
            if (!this.open) {
                this.open = true;
                this.keepChanges();
                this.$nextTick(() => this.$refs.stay?.focus());
            }
        } else if (this.open) {
            this.open = false; // activity in another tab
            this.discardDraft();
        }
    },

    request(url, method) {
        return fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
        });
    },

    /** Tell the server the person is here. Returns false if the server has already ended the session. */
    async ping() {
        this.lastPing = Date.now();
        try {
            const response = await this.request(keepAliveUrl, 'POST');
            if (response.status === 401 || response.status === 419) {
                this.leave();

                return false;
            }

            return response.ok;
        } catch {
            return false; // offline: the next activity tries again
        }
    },

    async stay() {
        if (this.busy) return;
        this.busy = true;
        const ok = await this.ping();
        this.busy = false;
        if (!ok) return;

        this.lastActivity = Date.now();
        this.store(this.lastActivity);
        this.open = false;
        this.discardDraft();
    },

    /** Keep any unsaved changes in the page as a draft on the server. */
    keepChanges() {
        this.saving = saveDraft(draftUrl).then((result) => {
            this.saved = result === true;
            if (result === 'expired') this.leave(); // the server already ended the session and set the sign-in message

            return this.saved;
        });

        return this.saving;
    },

    /** The person is still here, so the draft is not needed. */
    async discardDraft() {
        if (!this.saving) return;
        await this.saving;
        if (!this.saved) return;
        this.saved = false;
        this.saving = null;
        dropDraft(draftUrl);
    },

    /** Time is up here: cover the page, have the server sign out, then go to the sign-in page. */
    async end() {
        this.ended = true;
        this.open = false;
        // Time ran out without the warning being seen (a laptop that slept): keep the changes if the server still allows it.
        if (!this.saving) this.keepChanges();
        await this.saving;
        if (this.gone) return;
        try {
            await this.request(statusUrl, 'GET'); // the server signs out (and sets the notice) when it agrees time is up
        } catch {
            // Offline: the page stays covered; leaving still happens below.
        }
        this.leave();
    },

    leave() {
        this.ended = true;
        this.gone = true;
        window.location.assign(loginUrl);
    },
});
