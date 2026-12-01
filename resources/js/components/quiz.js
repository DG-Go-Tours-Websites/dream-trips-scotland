/**
 * Hero survey: one question per step, answers held here and posted with the
 * contact form as hidden "quiz[key]" fields. Steps come from the database.
 *
 * @param {string[]} keys     step keys in order
 * @param {number}   start    step to open on (the contact form after a failed submit)
 * @param {object}   answers  previously submitted answers
 */
export default (keys, start = 0, answers = {}) => ({
    keys,
    index: start,
    answers: { ...answers },

    get total() {
        return this.keys.length + 1; // the contact form is the last step
    },

    /** Tile questions move on as soon as an option is picked. */
    choose(key, value) {
        this.answers[key] = value;
        this.next();
    },

    next() {
        if (this.index < this.keys.length) this.move(this.index + 1);
    },

    back() {
        if (this.index > 0) this.move(this.index - 1);
    },

    move(index) {
        this.index = index;
        // Move focus to the new question so keyboard and screen reader users follow along.
        this.$nextTick(() => this.$root.querySelector(`[data-step="${index}"] [data-focus]`)?.focus({ preventScroll: true }));
    },
});
