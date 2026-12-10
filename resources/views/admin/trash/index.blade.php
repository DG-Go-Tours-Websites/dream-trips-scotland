@php
    $keep = \App\Support\Versioning\Trash::KEEP_DAYS;
    $user = auth()->user();
@endphp
<x-admin::layout title="Trash">
    <p class="mb-4 max-w-3xl text-slate-600">Deleted content is kept here for {{ $keep }} days, then removed for good. It is not shown on the website. Enquiries are not kept here.</p>

    @if (! $user->isAdmin())
        <p class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900">Only an Admin can restore or permanently delete.</p>
    @endif

    <div class="card table-wrap" @if ($user->isAdmin()) data-purge-list data-options="{{ route('admin.trash.passkey') }}" @endif>
        <table class="table">
            <thead><tr><th>Item</th><th>Deleted (UTC)</th><th>Removed for good</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="align-top">
                        <td><span class="text-sm text-slate-500">{{ $item['kind'] }}</span><br><span class="font-semibold">{{ $item['label'] }}</span>
                            @if ($item['note'])<br><span class="text-sm text-amber-800">{{ $item['note'] }}</span>@endif
                        </td>
                        <td class="whitespace-nowrap">{{ $item['model']->deleted_at->format('j M Y, H:i') }}</td>
                        <td class="whitespace-nowrap">{{ $item['model']->deleted_at->addDays($keep)->format('j M Y') }}</td>
                        <td>
                            @if ($user->isAdmin())
                                <div class="flex flex-wrap items-start justify-end gap-2">
                                    <form method="post" action="{{ route('admin.trash.restore', [$item['type'], $item['model']->id]) }}">
                                        @csrf
                                        <button class="btn btn-small" type="submit" @disabled($item['note'])>Restore</button>
                                    </form>
                                    <details>
                                        <summary class="btn btn-small btn-danger cursor-pointer">Delete permanently</summary>
                                        <form method="post" action="{{ route('admin.trash.destroy', [$item['type'], $item['model']->id]) }}" class="mt-2 w-64 space-y-2" data-purge>
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="credential">
                                            <label class="block"><span class="label">Your password</span><input class="input" type="password" name="password" autocomplete="current-password"></label>
                                            <button class="btn btn-small btn-danger" type="submit" data-confirm="Delete “{{ $item['label'] }}” for good? This cannot be undone.">Delete for good</button>
                                            @if ($user->passkeys()->exists())
                                                <button class="btn btn-small" type="button" data-purge-passkey>Use a passkey instead</button>
                                            @endif
                                            <p class="text-sm text-red-800" data-purge-message hidden role="alert"></p>
                                        </form>
                                    </details>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">The Trash is empty.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin::layout>
