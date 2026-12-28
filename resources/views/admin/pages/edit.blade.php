<x-admin::layout :title="'Edit page: '.$page->title">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.pages.index') }}">Back to pages</a>
        @if ($isPublic)<a class="btn" href="{{ $page->slug === 'home' ? url('/') : url($page->slug) }}" target="_blank" rel="noopener">View page</a>@endif
    </x-slot:actions>

    <form method="post" action="{{ route('admin.pages.update', $page) }}" class="space-y-4" data-draft>
        @csrf @method('PUT')

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Page</h2>
            <x-admin::field name="title" label="Title" :value="$page->title" required class="sm:col-span-2" />
            @if ($isPublic)
                <x-admin::field name="seo_title" label="Search title" :value="$page->seo_title" class="sm:col-span-2" help="Shown in search results and the browser tab. About 60 characters." />
                <x-admin::field name="meta_description" label="Search description" type="textarea" :value="$page->meta_description" class="sm:col-span-2" help="About 150 characters." />
                <x-admin::field name="social_media_id" label="Sharing image" type="media" :value="$page->social_media_id" />
                <x-admin::field name="noindex" label="Hide from search engines" type="checkbox" :value="$page->noindex" />
            @endif
        </section>

        @if ($isText)
            <section class="card">
                <x-admin::field name="body" label="Page text" type="richtext" :value="$page->body"
                                help="{company}, {phone}, {email} and {address} are replaced with the site settings. Have a lawyer check changes to legal pages." />
            </section>
        @endif

        @foreach ($page->sections as $section)
            @php
                $key = "sections[{$section->id}]";
                $shared = $section->data['shared'] ?? null;
            @endphp
            <details class="card" @if ($loop->first || old("sections.{$section->id}")) open @endif>
                <summary class="font-bold">
                    {{ \Illuminate\Support\Str::headline($section->key) }}
                    @if (! empty($section->data['heading']))<span class="font-normal text-slate-500">— {{ \Illuminate\Support\Str::limit($section->data['heading'], 60) }}</span>@endif
                    @unless ($section->is_active)<span class="badge badge-amber ml-2">Hidden</span>@endunless
                </summary>
                <div class="mt-4 space-y-3">
                    <div class="flex flex-wrap items-end gap-6">
                        <x-admin::field :name="$key.'[is_active]'" label="Show this section" type="checkbox" :value="$section->is_active" />
                        <x-admin::field :name="$key.'[sort_order]'" label="Position on the page" type="number" :value="$section->sort_order" />
                    </div>
                    @if ($shared)
                        @php [$from, $block] = explode('.', $shared, 2); @endphp
                        <p class="rounded-md bg-blue-50 p-3 text-sm">
                            This block is shared. Edit its wording on the
                            <a class="underline" href="{{ route('admin.pages.edit', \App\Models\Page::where('slug', $from)->firstOrFail()) }}">{{ $from }} page</a>
                            (section “{{ \Illuminate\Support\Str::headline($block) }}”). Anything listed below applies to this page only.
                        </p>
                    @endif
                    @foreach ($section->data as $field => $value)
                        @include('admin.pages.value', ['name' => "{$key}[data][{$field}]", 'key' => $field, 'value' => $value])
                    @endforeach
                </div>
            </details>
        @endforeach

        <input type="hidden" name="form_complete" value="1">
        <div class="sticky bottom-0 border-t border-slate-200 bg-[#f3f5f7] py-3">
            <button class="btn btn-primary" type="submit">Save page</button>
        </div>
    </form>
</x-admin::layout>
