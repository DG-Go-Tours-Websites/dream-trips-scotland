@php
    $notes = [
        'shared' => 'Blocks used on several pages (how to book, reviews strip, opening banner…)',
        'package-template' => 'Wording shown on every package page',
        'home' => 'The home page, including the survey wording',
    ];
@endphp
<x-admin::layout title="Pages">
    <p class="mb-4 text-slate-600">Reviews, FAQs, staff, partners and articles have their own menu entries.</p>
    <div class="card table-wrap">
        <table class="table">
            <thead><tr><th>Page</th><th>Address</th><th>Sections</th><th>Search</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>
                            <a class="font-semibold text-brand underline" href="{{ route('admin.pages.edit', $page) }}">{{ $page->title }}</a>
                            @isset($notes[$page->slug])<p class="text-xs text-slate-500">{{ $notes[$page->slug] }}</p>@endisset
                        </td>
                        <td>{{ in_array($page->slug, ['shared', 'package-template'], true) ? '—' : ($page->slug === 'home' ? '/' : '/'.$page->slug) }}</td>
                        <td>{{ $page->sections_count ?: 'Text' }}</td>
                        <td>@if ($page->noindex)<span class="badge badge-amber">Hidden</span>@endif</td>
                        <td class="text-right"><a class="btn btn-small" href="{{ route('admin.pages.edit', $page) }}">Edit<span class="sr-only">: {{ $page->title }}</span></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin::layout>
