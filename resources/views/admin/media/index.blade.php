<x-admin::layout title="Images">
    <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="card mb-4 flex flex-wrap items-end gap-3">
        @csrf
        <label class="grow">
            <span class="label">Upload images (JPG, PNG, WebP or GIF, up to 10 MB each)</span>
            <input class="input" type="file" name="files[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
        </label>
        <button class="btn btn-primary" type="submit">Upload</button>
        <p class="w-full text-xs text-slate-500">Use only photos the company has the right to use. Each is resized for phones and desktops automatically.</p>
    </form>

    <form method="get" class="mb-4 flex flex-wrap items-center gap-3">
        <label class="grow sm:max-w-sm"><span class="sr-only">Search</span><input class="input" type="search" name="q" value="{{ $search }}" placeholder="Search by description or file name"></label>
        <label class="flex items-center gap-2"><input type="checkbox" class="size-4" name="missing" value="1" @checked($missingOnly)> Missing files only ({{ $missingCount }})</label>
        <button class="btn" type="submit">Search</button>
    </form>

    <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6">
        @forelse ($media as $item)
            <li class="card p-2">
                <a href="{{ route('admin.media.edit', $item) }}" class="block">
                    @if ($item->url(480))
                        <img src="{{ $item->url(480) }}" alt="{{ $item->alt }}" class="h-28 w-full rounded object-cover" loading="lazy">
                    @else
                        <span class="flex h-28 items-center justify-center rounded bg-amber-50 text-center text-xs">Missing file</span>
                    @endif
                    <span class="mt-1 block truncate text-xs">{{ $item->alt ?: $item->source ?: 'No description' }}</span>
                </a>
            </li>
        @empty
            <li class="col-span-full">No images found.</li>
        @endforelse
    </ul>
    <div class="mt-4">{{ $media->links() }}</div>
</x-admin::layout>
