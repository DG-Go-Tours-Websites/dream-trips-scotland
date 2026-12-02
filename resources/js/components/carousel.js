/**
 * Dots, autoplay and mouse dragging for a scroll-snap track (x-ref="track").
 * Touch swiping and keyboard scrolling are native browser behaviour; a mouse cannot
 * scroll by dragging on its own, so that is added here.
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

        this.dragging(track);

        // Measuring forces the browser to lay the page out, so wait until the row is nearly in view.
        // After that, recalculate whenever its size changes (rotation, resize).
        const near = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting) return;
            near.disconnect();
            new ResizeObserver(() => this.measure()).observe(track);
        }, { rootMargin: '400px' });
        near.observe(this.$el);

        if (autoplay && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            new IntersectionObserver(([entry]) => (this.visible = entry.isIntersecting)).observe(this.$el);
            setInterval(() => {
                if (this.visible && !this.paused && !document.hidden) this.go((this.page + 1) % this.pages);
            }, autoplay);
        }
    },

    /** Drag the row with a mouse. A plain click on a link or button still works: dragging starts after 5px. */
    dragging(track) {
        let start = null;
        let suppressClick = false;

        // Stop the browser dragging a card's link or picture around instead of the row.
        track.addEventListener('dragstart', (event) => event.preventDefault());

        track.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse' || event.button !== 0) return;
            start = { x: event.clientX, left: track.scrollLeft, moved: false };
        });

        track.addEventListener('pointermove', (event) => {
            if (!start) return;
            const distance = event.clientX - start.x;

            if (!start.moved && Math.abs(distance) > 5) {
                start.moved = true;
                this.paused = true;
                track.setPointerCapture(event.pointerId);
                track.classList.add('dragging'); // switches snapping off so the row follows the pointer
            }
            if (start.moved) track.scrollLeft = start.left - distance;
        });

        const release = () => {
            if (!start) return;
            const moved = start.moved;
            start = null;
            if (!moved) return;

            suppressClick = true; // the click that ends a drag must not open the card under the pointer
            setTimeout(() => (suppressClick = false), 0);
            track.classList.remove('dragging');
            this.go(this.current());
        };
        track.addEventListener('pointerup', release);
        track.addEventListener('pointercancel', release);

        track.addEventListener('click', (event) => {
            if (!suppressClick) return;
            event.preventDefault();
            event.stopPropagation();
        }, true);
    },

    step() {
        const [first, second] = this.$refs.track.children;

        return second ? second.offsetLeft - first.offsetLeft : this.$refs.track.clientWidth;
    },

    measure() {
        const track = this.$refs.track;
        this.pages = Math.max(1, Math.round((track.scrollWidth - track.clientWidth) / this.step()) + 1);
        track.classList.toggle('draggable', this.pages > 1);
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
