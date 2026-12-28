@php
    $editing = $package->exists;
    $lines = fn (string $field) => implode("\n", $package->{$field} ?? []);
    $paragraphs = $package->description && ! str_contains($package->description, '<')
        ? collect(preg_split('/\R{2,}/', $package->description))->map(fn ($p) => '<p>'.e($p).'</p>')->implode("\n")
        : $package->description;
    $remove = 'btn btn-small btn-danger';
@endphp
<x-admin::layout :title="$editing ? 'Edit package' : 'Add package'">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.packages.index') }}">Back to packages</a>
        @if ($editing)<a class="btn" href="{{ route('packages.show', $package) }}" target="_blank" rel="noopener">View page</a>@endif
    </x-slot:actions>

    <form method="post" action="{{ $editing ? route('admin.packages.update', $package) : route('admin.packages.store') }}" class="space-y-4" data-unsaved-warning data-draft>
        @csrf
        @if ($editing) @method('PUT') @endif

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Basics</h2>
            <x-admin::field name="title" label="Title" :value="$package->title" required class="sm:col-span-2" />
            <x-admin::field name="slug" label="Address" :value="$package->slug" help="The page is /package/this-text. Leave blank to make it from the title." class="sm:col-span-2" />
            <x-admin::field name="tour_type_id" label="Tour type" type="select" :value="$package->tour_type_id" :options="['' => 'None'] + $types->all()" />
            <x-admin::field name="destination_id" label="Destination" type="select" :value="$package->destination_id" :options="['' => 'None'] + $destinations->all()" />
            <x-admin::field name="days" label="Days" type="number" :value="$package->days" />
            <x-admin::field name="nights" label="Nights" type="number" :value="$package->nights" />
            <x-admin::field name="price" label="Price from (whole dollars)" type="number" :value="$package->price" />
            <x-admin::field name="regular_price" label="Earlier price (crossed out)" type="number" :value="$package->regular_price" help="Only a price you really charged before." />
            <x-admin::field name="currency" label="Currency" :value="$package->currency" required />
        </section>

        <section class="card space-y-4">
            <h2 class="card-title">Words</h2>
            <x-admin::field name="summary" label="Short summary" type="textarea" :value="$package->summary" />
            <x-admin::field name="description" label="Description" type="richtext" :value="$paragraphs" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin::field name="highlights" label="Highlights (one per line)" type="textarea" rows="7" :value="$lines('highlights')" />
                <x-admin::field name="overnights" label="Overnights (one per line)" type="textarea" rows="7" :value="$lines('overnights')" />
                <x-admin::field name="inclusions" label="Included (one per line)" type="textarea" rows="5" :value="$lines('inclusions')" />
                <x-admin::field name="exclusions" label="Not included (one per line)" type="textarea" rows="5" :value="$lines('exclusions')" />
                <x-admin::field name="perks" label="Tick list on cards (one per line)" type="textarea" rows="4" :value="$lines('perks')" />
            </div>
        </section>

        <section class="card grid gap-4 sm:grid-cols-3">
            <h2 class="card-title sm:col-span-3">Social proof and offer</h2>
            <p class="text-sm text-slate-600 sm:col-span-3">Enter only real figures and real offers. Advertising rules require evidence.</p>
            <x-admin::field name="booked_count" label="People booked" type="number" :value="$package->booked_count" />
            <x-admin::field name="review_count" label="Review count" type="number" :value="$package->review_count" />
            <x-admin::field name="review_noun" label="Words after the review count" :value="$package->review_noun" required />
            <x-admin::field name="urgency_style" label="Countdown line" type="select" :value="$package->urgency_style" :options="['' => 'None', 'price_rise' => 'Prices go up in …', 'time_left' => 'Only … left']" />
            <x-admin::field name="offer_ends_at" label="Offer ends (UTC)" type="datetime-local" :value="$package->offer_ends_at?->format('Y-m-d\TH:i')" help="The line disappears after this time." />
            <x-admin::field name="urgency_label" label="Own wording instead (optional)" :value="$package->urgency_label" />
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Main images</h2>
            <x-admin::field name="card_media_id" label="Card image" type="media" :value="$package->card_media_id" />
            <x-admin::field name="hero_media_id" label="Top of page image" type="media" :value="$package->hero_media_id" />
            <x-admin::field name="map_media_id" label="Route map" type="media" :value="$package->map_media_id" />
        </section>

        <section class="card" x-data="repeater({{ Js::from($gallery) }}, { media: null, alt: '' })">
            <h2 class="card-title">Gallery</h2>
            <ul class="space-y-3">
                <template x-for="(row, i) in items" :key="row.key">
                    <li class="flex flex-wrap items-center gap-3 border-b border-slate-100 pb-3">
                        <input type="hidden" :name="`gallery[${i}][media_id]`" :value="row.media?.id">
                        <img :src="row.media?.url" alt="" class="h-16 w-24 rounded bg-slate-100 object-cover">
                        <label class="min-w-[220px] flex-1"><span class="label">Description (required)</span><input class="input" :name="`gallery[${i}][alt]`" x-model="row.alt" required></label>
                        <button type="button" class="btn btn-small" @click="move(i, -1)" :disabled="i === 0" aria-label="Move photo up">↑</button>
                        <button type="button" class="btn btn-small" @click="move(i, 1)" :disabled="i === items.length - 1" aria-label="Move photo down">↓</button>
                        <button type="button" class="{{ $remove }}" @click="remove(i)">Remove</button>
                    </li>
                </template>
            </ul>
            <button type="button" class="btn mt-3" @click="$store.picker.show((image) => add({ media: image, alt: image.alt }))">Add photo</button>
        </section>

        <section class="card" x-data="repeater({{ Js::from($itinerary) }}, { title: '', body: '', photos: [] })">
            <h2 class="card-title">Itinerary</h2>
            <ol class="space-y-4">
                <template x-for="(day, i) in items" :key="day.key">
                    <li class="space-y-2 rounded-md border border-slate-200 p-3">
                        <div class="flex flex-wrap items-end gap-2">
                            <label class="min-w-[220px] flex-1"><span class="label">Day title</span><input class="input" :name="`itinerary[${i}][title]`" x-model="day.title" required></label>
                            <button type="button" class="btn btn-small" @click="move(i, -1)" :disabled="i === 0" aria-label="Move day up">↑</button>
                            <button type="button" class="btn btn-small" @click="move(i, 1)" :disabled="i === items.length - 1" aria-label="Move day down">↓</button>
                            <button type="button" class="{{ $remove }}" @click="remove(i)">Remove day</button>
                        </div>
                        <label class="block"><span class="label">What happens</span><textarea class="input" rows="4" :name="`itinerary[${i}][body]`" x-model="day.body"></textarea></label>
                        <div class="flex flex-wrap items-center gap-2">
                            <template x-for="(photo, p) in day.photos" :key="`${photo.id}-${p}`">
                                <span class="relative">
                                    <input type="hidden" :name="`itinerary[${i}][media_ids][]`" :value="photo.id">
                                    <img :src="photo.url" :alt="photo.alt" class="h-16 w-24 rounded bg-slate-100 object-cover">
                                    <button type="button" class="absolute -right-2 -top-2 size-6 rounded-full border border-slate-300 bg-white text-sm" @click="day.photos.splice(p, 1)" aria-label="Remove photo">×</button>
                                </span>
                            </template>
                            <button type="button" class="btn btn-small" @click="$store.picker.show((image) => day.photos.push(image))">Add photo</button>
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="btn mt-3" @click="add()">Add day</button>
        </section>

        <section class="card" x-data="repeater({{ Js::from($faqs) }}, { question: '', answer: '' })">
            <h2 class="card-title">Questions about this package</h2>
            <ul class="space-y-3">
                <template x-for="(faq, i) in items" :key="faq.key">
                    <li class="space-y-2 rounded-md border border-slate-200 p-3">
                        <label class="block"><span class="label">Question</span><input class="input" :name="`faqs[${i}][question]`" x-model="faq.question" required></label>
                        <label class="block"><span class="label">Answer</span><textarea class="input" rows="3" :name="`faqs[${i}][answer]`" x-model="faq.answer" required></textarea></label>
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-small" @click="move(i, -1)" :disabled="i === 0" aria-label="Move question up">↑</button>
                            <button type="button" class="btn btn-small" @click="move(i, 1)" :disabled="i === items.length - 1" aria-label="Move question down">↓</button>
                            <button type="button" class="{{ $remove }}" @click="remove(i)">Remove</button>
                        </div>
                    </li>
                </template>
            </ul>
            <button type="button" class="btn mt-3" @click="add()">Add question</button>
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Search engines and sharing</h2>
            <x-admin::field name="seo_title" label="Search title" :value="$package->seo_title" help="Blank uses the package title." class="sm:col-span-2" />
            <x-admin::field name="meta_description" label="Search description" type="textarea" :value="$package->meta_description" class="sm:col-span-2" />
            <x-admin::field name="social_media_id" label="Sharing image" type="media" :value="$package->social_media_id" />
            <x-admin::field name="noindex" label="Hide from search engines" type="checkbox" :value="$package->noindex" />
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Display</h2>
            <x-admin::field name="is_published" label="Published (visible on the website)" type="checkbox" :value="$package->is_published" />
            <x-admin::field name="is_featured" label="Show on the home page" type="checkbox" :value="$package->is_featured" />
            <x-admin::field name="sort_order" label="Position in lists" type="number" :value="$package->sort_order" help="Lower numbers come first." />
            <x-admin::field name="home_order" label="Position on the home page" type="number" :value="$package->home_order" />
        </section>

        <input type="hidden" name="form_complete" value="1">
        <div class="sticky bottom-0 flex gap-2 border-t border-slate-200 bg-[#f3f5f7] py-3">
            <button class="btn btn-primary" type="submit">{{ $editing ? 'Save changes' : 'Save package' }}</button>
            {{-- Leaves without saving; asks first when something was changed. --}}
            <a class="btn" href="{{ route('admin.packages.index') }}" data-discard>Cancel</a>
        </div>
    </form>
</x-admin::layout>
