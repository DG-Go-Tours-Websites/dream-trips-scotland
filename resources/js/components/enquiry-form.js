/**
 * reCAPTCHA and submit handling for <x-enquiry-form>. Google's script is requested only when a
 * form is about to be seen or used, and each form renders its own widget.
 * The server checks everything again; this only gives quick feedback.
 */
let google;

function loadRecaptcha() {
    google ??= new Promise((resolve, reject) => {
        window.dtsRecaptchaReady = () => resolve(window.grecaptcha);
        const script = document.createElement('script');
        script.src = 'https://www.google.com/recaptcha/api.js?onload=dtsRecaptchaReady&render=explicit';
        script.async = true;
        script.onerror = () => {
            google = undefined; // allow another try
            script.remove();
            reject(new Error('reCAPTCHA failed to load'));
        };
        document.head.appendChild(script);
    });

    return google;
}

export default (siteKey, required = true) => ({
    widget: null,
    rendering: false,
    sending: false,
    captchaError: '',

    init() {
        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                this.captcha();
            }
        }, { rootMargin: '300px' });
        observer.observe(this.$refs.captcha);

        // Returning with the Back button must not leave the button stuck on "Sending".
        window.addEventListener('pageshow', () => (this.sending = false));
    },

    async captcha() {
        if (this.rendering || !siteKey) return;
        this.rendering = true;

        try {
            const grecaptcha = await loadRecaptcha();
            const box = this.$refs.captcha;
            this.widget = grecaptcha.render(box, {
                sitekey: siteKey,
                size: box.clientWidth > 0 && box.clientWidth < 304 ? 'compact' : 'normal',
                callback: () => (this.captchaError = ''),
            });
            this.captchaError = '';
        } catch {
            this.rendering = false;
            this.captchaError = 'The “I’m not a robot” check could not load. Check your connection and try again, or call or email us.';
        }
    },

    /** A click anywhere in a date box opens the calendar, not only on its icon. Browsers without showPicker() keep their default. */
    openCalendar(input) {
        try {
            input.showPicker?.();
        } catch {
            // Not allowed here (for example, not started by the visitor): the box still works by typing.
        }
    },

    submit(event) {
        if (required && (this.widget === null || !window.grecaptcha.getResponse(this.widget))) {
            event.preventDefault();
            this.captchaError = this.widget === null
                ? 'Please wait for the “I’m not a robot” box to appear, then tick it.'
                : 'Please tick “I’m not a robot”.';
            this.captcha();

            return;
        }

        this.sending = true;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'enquiry_submit',
            form_name: event.target.elements.form_name.value,
            package_name: event.target.elements.package_name?.value || '',
        });
    },
});
