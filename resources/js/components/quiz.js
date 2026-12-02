/**
 * Hero survey: one question per step, answers held here and posted with the
 * contact form as hidden "quiz[key]" fields. Steps come from the database.
 *
 * @param {string[]} keys     step keys in order
 * @param {number}   start    step to open on (the contact form after a failed submit)
 * @param {object}   answers  previously submitted answers
 * @param {string[]} selects  keys of the drop-down questions
 */
export default (keys, start = 0, answers = {}, selects = []) => ({
    keys,
    selects,
    index: start,
    answers: { ...answers },
    browsing: false, // true while someone is browsing a drop-down with the arrow keys

    get total() {
        return this.keys.length + 1; // the contact form is the last step
    },

    /** Tile questions move on as soon as an option is picked. */
    choose(key, value) {
        this.answers[key] = value;
        this.next();
    },

    /**
     * Drop-down questions move on as soon as an option is picked with a mouse or touch.
     * Arrow keys change the value as they go, so with the keyboard Enter confirms instead.
     */
    pick(key, value) {
        this.answers[key] = value;
        if (value && !this.browsing) this.next();
    },

    keyed(event, key) {
        if (['ArrowUp', 'ArrowDown', 'PageUp', 'PageDown', 'Home', 'End'].includes(event.key)) {
            this.browsing = true;
        } else if (event.key === 'Enter' && this.answers[key]) {
            event.preventDefault(); // do not submit the form behind the survey
            this.browsing = false;
            this.next();
        }
    },

    next() {
        if (this.index < this.keys.length) this.move(this.index + 1);
    },

    back() {
        if (this.index > 0) this.move(this.index - 1);
        // With no Next button, an answered drop-down would trap the visitor: choose again to go on.
        if (this.selects.includes(this.keys[this.index])) delete this.answers[this.keys[this.index]];
    },

    move(index) {
        this.index = index;
        this.browsing = false;
        // Move focus to the new question so keyboard and screen reader users follow along.
        // The step is shown a moment later, and a hidden control cannot take focus, so try again until it is.
        const target = () => this.$root.querySelector(`[data-step="${index}"] [data-focus]`);
        let tries = 0;
        const focus = () => {
            const control = target();
            if (control?.checkVisibility()) control.focus({ preventScroll: true });
            else if (++tries < 20 && this.index === index) requestAnimationFrame(focus);
        };
        this.$nextTick(focus);
    },
});
