<x-admin::layout title="Image">
    <x-slot:actions><a class="btn" href="{{ route('admin.media.index') }}">Back to images</a></x-slot:actions>

    <div class="grid items-start gap-4 lg:grid-cols-2">
        <div class="card">
            @if ($media->url(800))
                <img src="{{ $media->url(800) }}" alt="{{ $media->alt }}" class="max-h-[420px] w-full rounded object-contain">
                <p class="mt-2 text-sm text-slate-600">{{ $media->width }} × {{ $media->height }} pixels</p>
            @else
                <p class="rounded bg-amber-50 p-6 text-center">The file for this image has not been supplied. Upload it here.</p>
            @endif
            @if ($media->source)<p class="mt-1 break-all text-sm text-slate-600">Original file: {{ $media->source }}</p>@endif
        </div>

        <div class="space-y-4">
            <form method="post" action="{{ route('admin.media.update', $media) }}" enctype="multipart/form-data" class="card space-y-4">
                @csrf @method('PUT')
                <x-admin::field name="alt" label="Description for screen readers and search engines" :value="$media->alt" help="Say what is in the photo. Leave blank only for pure decoration." />
                <label class="block"><span class="label">Replace the file</span><input class="input" type="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif"></label>
                <button class="btn btn-primary" type="submit">Save</button>
            </form>

            <section class="card">
                <h2 class="card-title">Used in</h2>
                @if ($uses)
                    <ul class="list-disc pl-5">@foreach ($uses as $use)<li>{{ $use }}</li>@endforeach</ul>
                @else
                    <p class="mb-3">Not used anywhere.</p>
                    <form method="post" action="{{ route('admin.media.destroy', $media) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit" data-confirm="Delete this image? This cannot be undone.">Delete image</button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-admin::layout>
