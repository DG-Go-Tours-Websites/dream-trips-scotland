/** Mobile menu, drop-down toggles and the "stuck to the top" state. */
export default () => ({
    menu: false,
    dropdown: null,
    stuck: false,

    init() {
        const update = () => (this.stuck = window.scrollY > 120);
        window.addEventListener('scroll', update, { passive: true });
        update();
    },

    toggle(name) {
        this.dropdown = this.dropdown === name ? null : name;
    },

    close() {
        this.menu = false;
        this.dropdown = null;
    },
});
