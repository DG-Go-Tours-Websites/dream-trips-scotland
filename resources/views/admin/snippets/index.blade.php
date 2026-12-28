<x-admin::layout title="Header & Footer">
    <x-slot:actions><a class="btn btn-primary" href="{{ route('admin.snippets.create') }}">Add code</a></x-slot:actions>

    <p class="mb-4 max-w-3xl text-slate-600">
        Add scripts (tracking, chat widgets, pixels), styles or any HTML to the public pages. Choose where it goes (in &lt;head&gt;, the start or the end of &lt;body&gt;)
        and whether it runs on the entire website or only on specific pages. This code runs in every visitor's browser, so only paste code from sources you trust.
    </p>

    <div class="card table-wrap">
        <table class="table">
            <thead><tr><th>Name</th><th>Type</th><th>Placed</th><th>Runs on</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($snippets as $snippet)
                    @php $names = $snippet->scope === 'pages' ? \App\Admin\SnippetTargets::names($snippet->pages ?? []) : []; @endphp
                    <tr>
                        <td><a class="font-semibold text-brand underline" href="{{ route('admin.snippets.edit', $snippet) }}">{{ $snippet->name }}</a></td>
                        <td>{{ $snippet->typeLabel() }}</td>
                        <td>{{ $snippet->placementLabel() }}</td>
                        <td>
                            @if ($snippet->scope === 'all')
                                Entire website
                            @else
                                <span title="{{ implode(', ', $names) }}">{{ count($names) }} {{ \Illuminate\Support\Str::plural('page', count($names)) }}</span>
                                <p class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit(implode(', ', $names), 60) }}</p>
                            @endif
                        </td>
                        <td>
                            <form method="post" action="{{ route('admin.snippets.toggle', $snippet) }}">
                                @csrf @method('PATCH')
                                <button type="submit" @class(['badge', 'badge-green' => $snippet->is_active]) aria-label="{{ $snippet->is_active ? 'Active' : 'Paused' }}: {{ $snippet->is_active ? 'pause' : 'resume' }} {{ $snippet->name }}">{{ $snippet->is_active ? 'Active' : 'Paused' }}</button>
                            </form>
                        </td>
                        <td>
                            <div class="flex justify-end gap-2">
                                <a class="btn btn-small" href="{{ route('admin.snippets.edit', $snippet) }}">Edit<span class="sr-only">: {{ $snippet->name }}</span></a>
                                <form method="post" action="{{ route('admin.snippets.destroy', $snippet) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete “{{ $snippet->name }}”? It will stop running on the website and this cannot be undone.">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Nothing added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin::layout>
