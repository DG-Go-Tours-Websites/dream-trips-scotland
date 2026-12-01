/**
 * Cookie choices with Google Consent Mode. The choice is stored for six months in "dts_consent"
 * as a0m0 (analytics, marketing). The defaults, all refused, are set in the page head.
 */
const COOKIE = 'dts_consent';

export default () => ({
    open: false,
    customising: false,
    analytics: false,
    marketing: false,

    init() {
        const saved = document.cookie.match(new RegExp(`(?:^|; )${COOKIE}=a([01])m([01])`));

        if (saved) {
            this.analytics = saved[1] === '1';
            this.marketing = saved[2] === '1';
        } else {
            this.open = true;
        }
    },

    /** Reopened from the "Cookie settings" link in the footer. */
    settings() {
        this.customising = true;
        this.open = true;
        this.$nextTick(() => this.$root.querySelector('input')?.focus());
    },

    choose(analytics, marketing) {
        this.analytics = analytics;
        this.marketing = marketing;

        const secure = location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = `${COOKIE}=a${Number(analytics)}m${Number(marketing)}; Max-Age=${60 * 60 * 24 * 180}; Path=/; SameSite=Lax${secure}`;

        window.dataLayer = window.dataLayer || [];
        // Consent Mode commands must be pushed as an "arguments" object.
        (function () {
            window.dataLayer.push(arguments);
        })('consent', 'update', {
            analytics_storage: analytics ? 'granted' : 'denied',
            ad_storage: marketing ? 'granted' : 'denied',
            ad_user_data: marketing ? 'granted' : 'denied',
            ad_personalization: marketing ? 'granted' : 'denied',
        });
        window.dataLayer.push({ event: 'cookie_consent_update' });

        this.open = false;
        this.customising = false;
    },
});
