{{-- The image chooser opened by media fields. --}}
<div x-data x-cloak x-show="$store.picker.open" class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/60 p-4" @keydown.escape.window="$store.picker.close()">
    <div class="my-auto w-full max-w-4xl rounded-lg bg-white p-4" role="dialog" aria-modal="true" aria-labelledby="picker-title" x-trap.noscroll="$store.picker.open">
        <div class="flex items-center justify-between gap-3">
            <h2 id="picker-title" class="text-lg font-bold">Choose an image</h2>
            <button type="button" class="btn btn-small" @click="$store.picker.close()">Close</button>
        </div>
        <div class="mt-3 flex flex-wrap gap-3">
            <label class="grow">
                <span class="sr-only">Search images</span>
                <input type="search" class="input" placeholder="Search by description or file name" x-model="$store.picker.query"
                       @input.debounce.400ms="$store.picker.search()" @keydown.enter.prevent="$store.picker.search()">
            </label>
            <label class="btn btn-primary">
                <span x-text="$store.picker.uploading ? 'Uploading…' : 'Upload new'"></span>
                <input type="file" class="sr-only" accept="image/jpeg,image/png,image/webp,image/gif" multiple @change="$store.picker.upload($event.target)">
            </label>
        </div>
        <p class="mt-2 text-danger" role="alert" x-show="$store.picker.error" x-text="$store.picker.error"></p>
        <ul class="mt-3 grid max-h-[55vh] grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-4">
            <template x-for="item in $store.picker.items" :key="item.id">
                <li>
                    <button type="button" class="block w-full rounded-md border border-slate-200 p-1 text-left hover:border-brand" @click="$store.picker.choose(item)">
                        <img :src="item.url" :alt="item.alt" class="h-24 w-full rounded object-cover" loading="lazy" x-show="item.url">
                        <span class="flex h-24 items-center justify-center rounded bg-slate-100 text-xs" x-show="!item.url">Missing file</span>
                        <span class="mt-1 block truncate text-xs" x-text="item.alt || item.label"></span>
                    </button>
                </li>
            </template>
        </ul>
        <p class="mt-2 text-sm text-slate-500" x-show="$store.picker.loading">Loading…</p>
        <p class="mt-2 text-sm text-slate-500" x-show="!$store.picker.loading && !$store.picker.items.length">No images found.</p>
        <button type="button" class="btn mt-3" x-show="$store.picker.more" @click="$store.picker.search($store.picker.page + 1)">Show more</button>
    </div>
</div>
