/**
 * The shared "choose an image" window. Any button can call:
 *   $store.picker.show((image) => { ... image.id, image.url, image.alt ... })
 */
const meta = (name) => document.querySelector(`meta[name="${name}"]`)?.content;

export default {
    open: false,
    loading: false,
    uploading: false,
    error: '',
    query: '',
    page: 1,
    more: false,
    items: [],
    callback: null,

    show(callback) {
        this.callback = callback;
        this.open = true;
        this.search();
    },

    close() {
        this.open = false;
        this.callback = null;
    },

    choose(item) {
        this.callback?.({ ...item });
        this.close();
    },

    async search(page = 1) {
        this.loading = true;
        this.error = '';

        const url = new URL(meta('media-picker'), window.location.origin);
        url.searchParams.set('q', this.query);
        url.searchParams.set('page', page);

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const data = await response.json();
            this.items = page === 1 ? data.items : [...this.items, ...data.items];
            this.page = page;
            this.more = data.more;
        } catch {
            this.error = 'The images could not be loaded. Reload the page and try again.';
        }

        this.loading = false;
    },

    async upload(input) {
        if (!input.files.length) return;
        this.uploading = true;
        this.error = '';

        const body = new FormData();
        [...input.files].forEach((file) => body.append('files[]', file));

        try {
            const response = await fetch(meta('media-upload'), {
                method: 'POST',
                headers: { Accept: 'application/json', 'X-CSRF-TOKEN': meta('csrf-token') },
                body,
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message);
            this.items = [...data.items, ...this.items];
        } catch (error) {
            this.error = error.message || 'The upload failed.';
        }

        input.value = '';
        this.uploading = false;
    },
};
