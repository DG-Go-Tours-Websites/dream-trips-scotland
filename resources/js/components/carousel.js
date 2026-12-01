/**
 * Dots and autoplay for a scroll-snap track (x-ref="track").
 * Swiping and keyboard scrolling are native browser behaviour.
 */
export default ({ autoplay = 0 } = {}) => ({
    page: 0,
    pages: 1,
    paused: false,
    visible: false,

    init() {
        const track = this.$refs.track;
        let frame;

        track.addEventListener('scroll', () => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(() => (this.page = this.current()));
        }, { passive: true });

        // Recalculate when the layout changes (rotation, resize).
        new ResizeObserver(() => this.measure()).observe(track);

        if (autoplay && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            new IntersectionObserver(([entry]) => (this.visible = entry.isIntersecting)).observe(this.$el);
            setInterval(() => {
                if (this.visible && !this.paused && !document.hidden) this.go((this.page + 1) % this.pages);
            }, autoplay);
        }
    },

    step() {
        const [first, second] = this.$refs.track.children;

        return second ? second.offsetLeft - first.offsetLeft : this.$refs.track.clientWidth;
    },

    measure() {
        const track = this.$refs.track;
        this.pages = Math.max(1, Math.round((track.scrollWidth - track.clientWidth) / this.step()) + 1);
        this.page = this.current();
    },

    current() {
        return Math.min(this.pages - 1, Math.round(this.$refs.track.scrollLeft / this.step()));
    },

    go(index) {
        this.$refs.track.scrollTo({ left: index * this.step() });
        this.page = index;
    },
});
