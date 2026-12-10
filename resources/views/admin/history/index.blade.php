@php
    $badge = ['created' => 'badge-green', 'updated' => 'badge-blue', 'duplicated' => 'badge-amber', 'deleted' => 'badge-red', 'restored' => 'badge-green', 'purged' => 'badge-red'];
    $empty = '<span class="text-slate-400">(empty)</span>';
@endphp
<x-admin::layout title="History">
    <p class="mb-4 max-w-3xl text-slate-600">Every change made in this admin: who did it, what changed and when. Entries are added automatically and cannot be edited or removed. An Admin can restore an earlier version.</p>

    <form method="get" class="card mb-4 grid items-end gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <label class="lg:col-span-2"><span class="label">Search</span><input class="input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Item name, field or value"></label>
        <label><span class="label">User</span>
            <select class="input" name="user">
                <option value="">All</option>
                @foreach ($users as $user)
                    <option @selected(($filters['user'] ?? '') === $user)>{{ $user }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="label">Action</span>
            <select class="input" name="action">
                <option value="">All</option>
                @foreach (\App\Models\ActivityLog::ACTIONS as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['action'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="label">Item type</span>
            <select class="input" name="type">
                <option value="">All</option>
                @foreach ($types as $type)
                    <option @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </label>
        <div class="grid grid-cols-2 gap-2 sm:col-span-3 lg:col-span-1 lg:grid-cols-1">
            <label><span class="label">From</span><input class="input" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
            <label><span class="label">To</span><input class="input" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
        </div>
        <div class="flex gap-2 sm:col-span-3 lg:col-span-6">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.history') }}">Clear</a>
        </div>
    </form>

    <div class="card table-wrap">
        <p class="mb-2 text-sm text-slate-600">{{ $entries->total() }} {{ Str::plural('entry', $entries->total()) }}</p>
        <table class="table">
            <thead><tr><th>When (UTC)</th><th>Who</th><th>Action</th><th>Item</th><th>What changed</th></tr></thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr class="align-top">
                        <td class="whitespace-nowrap">{{ $entry->created_at->format('j M Y, H:i') }}</td>
                        <td>{{ $entry->user_name }}<br><span class="text-sm text-slate-500">{{ \App\Models\AdminUser::ROLES[$entry->user_role] ?? ($entry->user_name === 'System' ? 'Automatic' : 'Admin') }}</span></td>
                        <td><span class="badge {{ $badge[$entry->action] ?? '' }}">{{ \App\Models\ActivityLog::ACTIONS[$entry->action] ?? $entry->action }}</span></td>
                        <td><span class="text-sm text-slate-500">{{ $entry->subject_type }}</span><br><span class="font-semibold">{{ $entry->subject_label }}</span></td>
                        <td class="min-w-[280px]">
                            @if ($entry->changes)
                                <details @if (count($entry->changes) <= 3) open @endif>
                                    <summary class="cursor-pointer text-sm text-brand underline">{{ count($entry->changes) }} {{ Str::plural('change', count($entry->changes)) }}</summary>
                                    <table class="mt-2 w-full text-sm">
                                        <thead><tr class="text-left text-slate-500"><th class="pr-3 font-medium">Field</th><th class="pr-3 font-medium">Before</th><th class="font-medium">After</th></tr></thead>
                                        <tbody>
                                            @foreach ($entry->changes as [$field, $old, $new])
                                                <tr class="border-t border-slate-100 align-top">
                                                    <td class="py-1 pr-3 font-medium">{{ $field }}</td>
                                                    <td class="max-w-[320px] whitespace-pre-line break-words py-1 pr-3 text-red-800">{!! $old === null ? $empty : e($old) !!}</td>
                                                    <td class="max-w-[320px] whitespace-pre-line break-words py-1 text-green-800">{!! $new === null ? $empty : e($new) !!}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </details>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                            @if (auth()->user()->isAdmin() && $restorer->restorable($entry))
                                <a class="btn btn-small mt-2" href="{{ route('admin.history.compare', $entry) }}">Restore this version</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No history matches.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $entries->onEachSide(1)->links('admin.pagination') }}</div>
</x-admin::layout>
