{{-- Picks one image and posts its id. --}}
@props(['name', 'value' => null])
@php
    $media = $value ? \App\Models\Media::find($value) : null;
    $data = $media ? \App\Services\MediaLibrary::summary($media) : null;
@endphp
<div x-data="{ media: JSON.parse($el.dataset.media) }" data-media="{{ json_encode($data) }}" class="flex flex-wrap items-center gap-3">
    <input type="hidden" name="{{ $name }}" value="{{ $media?->id }}" :value="media ? media.id : ''">
    <template x-if="media && media.url"><img :src="media.url" :alt="media.alt" class="h-16 w-24 rounded border border-slate-200 object-cover"></template>
    <template x-if="media && !media.url"><span class="flex h-16 w-24 items-center justify-center rounded bg-amber-50 text-center text-xs">Missing file</span></template>
    <template x-if="!media"><span class="flex h-16 w-24 items-center justify-center rounded bg-slate-100 text-xs text-slate-500">No image</span></template>
    <button type="button" class="btn btn-small" @click="$store.picker.show((image) => media = image)">Choose</button>
    <button type="button" class="btn btn-small" x-show="media" @click="media = null">Remove</button>
    <span class="max-w-xs truncate text-xs text-slate-500" x-text="media ? media.label : ''"></span>
</div>
