/** A list of rows that can be added, removed and reordered (gallery, itinerary, package FAQs). */
let next = 0;

export default (items, blank) => ({
    items: items.map((item) => ({ ...item, key: ++next })),

    add(extra = {}) {
        this.items.push({ ...JSON.parse(JSON.stringify(blank)), ...extra, key: ++next });
    },

    remove(index) {
        this.items.splice(index, 1);
    },

    move(index, step) {
        const target = index + step;
        if (target < 0 || target >= this.items.length) return;
        const [item] = this.items.splice(index, 1);
        this.items.splice(target, 0, item);
    },
});
