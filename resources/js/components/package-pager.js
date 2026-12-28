/**
 * Mobile paging for a list of package cards: `size` cards per page, a "Showing 1–4 of 9" counter and page buttons.
 * Each card hides itself with a max-lg class when its index is off the pageIndex page (the card markup reads `size` and `pageIndex` directly: a method would run in the carousel's scope), so large screens keep their carousel.
 * Without JavaScript every card is listed and the counter and buttons stay hidden (.js-only).
 */
export default ({ total = 0, size = 4 } = {}) => ({
    pageIndex: 0,
    total,
    size,

    get pageCount() {
        return Math.max(1, Math.ceil(this.total / this.size));
    },

    get from() {
        return this.pageIndex * this.size + 1;
    },

    get to() {
        return Math.min(this.total, (this.pageIndex + 1) * this.size);
    },

    goTo(page) {
        if (page < 0 || page >= this.pageCount || page === this.pageIndex) return;
        this.pageIndex = page;
        // Bring the counter (the top of the list) back into view so the visitor starts at the first new card.
        this.$nextTick(() => this.$refs.top.scrollIntoView({
            block: 'start',
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        }));
    },
});
