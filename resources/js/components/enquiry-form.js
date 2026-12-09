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
        this.phoneTyped(true);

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

    /** The chosen country's dialling code and how many digits follow it. */
    phoneRule() {
        const option = this.$root.querySelector('[name="country_code"]')?.selectedOptions[0];

        return option ? { dial: option.dataset.dial, digits: Number(option.dataset.digits) } : null;
    },

    /** The phone box holds the dialling code (added for the visitor) then digits only, no more than the country allows. */
    phoneTyped(initial = false) {
        const input = this.$root.querySelector('[name="phone"]');
        const rule = this.phoneRule();
        if (!input || !rule) return;

        const dial = rule.dial.replace(/\D/g, '');
        let national = input.value.replace(/\D/g, '');
        if (national.startsWith(dial)) national = national.slice(dial.length);
        if (dial === '61') national = national.replace(/^0+/, ''); // Australian numbers are often written with a leading 0
        national = national.slice(0, rule.digits);

        input.value = `${rule.dial} ${national}`;
        input.setCustomValidity(national.length === rule.digits ? '' : 'Please use a correct phone number.');
        if (!initial) input.classList.remove('is-invalid');
    },

    countryChanged() {
        this.phoneTyped();
    },

    /** Say so as soon as the visitor leaves a half-finished number. */
    phoneBlurred() {
        const input = this.$root.querySelector('[name="phone"]');
        if (input && /\d/.test(input.value.replace(/^\+\d+/, '')) && !input.checkValidity()) input.reportValidity();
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
