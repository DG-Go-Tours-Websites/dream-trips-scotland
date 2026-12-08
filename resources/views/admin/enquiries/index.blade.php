@php
    // The list's filters apart from the form and dates, carried into the export panel.
    $carried = array_intersect_key($filters, array_flip(['q', 'status', 'source']));
    $total = $formCounts->sum();
@endphp
<x-admin::layout title="Enquiries">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.enquiries.export', $filters) }}" data-export>Export CSV</a>
    </x-slot:actions>

    <details class="card mb-4" @if (request()->boolean('export')) open @endif>
        <summary class="cursor-pointer font-semibold">Export to CSV… <span class="font-normal text-slate-600">(choose the dates and forms)</span></summary>
        <form method="get" action="{{ route('admin.enquiries.export') }}" class="mt-4 space-y-4" data-export>
            @foreach ($carried as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <div class="grid max-w-xl gap-3 sm:grid-cols-2">
                <label><span class="label">From</span><input class="input" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
                <label><span class="label">To</span><input class="input" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
            </div>
            <p class="text-sm text-slate-600">
                Leave the dates empty to export everything.
                @if ($carried) The search, status and source chosen below are applied too. @endif
                Each file has only the columns that form fills in. Counts are for the filters now applied.
            </p>
            <ul class="divide-y divide-slate-200 rounded-md border border-slate-200">
                @foreach ($forms as $form)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-3 py-2">
                        <span><span class="font-semibold">{{ $form }}</span> <span class="text-sm text-slate-600">{{ $formCounts[$form] ?? 0 }} {{ Str::plural('enquiry', $formCounts[$form] ?? 0) }}</span></span>
                        <button class="btn btn-small" type="submit" name="form" value="{{ $form }}">Export CSV</button>
                    </li>
                @endforeach
                <li class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 px-3 py-2">
                    <span><span class="font-semibold">All forms</span> <span class="text-sm text-slate-600">{{ $total }} {{ Str::plural('enquiry', $total) }}</span></span>
                    <button class="btn btn-small btn-primary" type="submit" name="form" value="">Export CSV</button>
                </li>
            </ul>
        </form>
    </details>

    <form method="get" class="card mb-4 grid items-end gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <label class="lg:col-span-2"><span class="label">Search</span><input class="input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email, phone, package"></label>
        <label><span class="label">Status</span>
            <select class="input" name="status">
                <option value="">All</option>
                @foreach (\App\Models\Enquiry::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="label">Source</span>
            <select class="input" name="source">
                <option value="">All</option>
                @foreach ($sources as $source)
                    <option @selected(($filters['source'] ?? '') === $source)>{{ $source }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="label">Form</span>
            <select class="input" name="form">
                <option value="">All forms</option>
                @foreach ($forms as $form)
                    <option @selected(($filters['form'] ?? '') === $form)>{{ $form }}</option>
                @endforeach
            </select>
        </label>
        <label><span class="label">From</span><input class="input" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
        <label><span class="label">To</span><input class="input" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
        <div class="flex gap-2 sm:col-span-3 lg:col-span-6">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.enquiries.index') }}">Reset</a>
        </div>
    </form>

    <div class="card table-wrap">
        <p class="mb-2 text-sm text-slate-600">{{ $enquiries->total() }} enquiry(ies)</p>
        <table class="table">
            <thead><tr><th>Received (UTC)</th><th>Name</th><th>Contact</th><th>About</th><th>Source</th><th>Status</th><th>CRM</th></tr></thead>
            <tbody>
                @forelse ($enquiries as $enquiry)
                    <tr>
                        <td class="whitespace-nowrap">{{ $enquiry->created_at->format('j M Y, H:i') }}</td>
                        <td><a class="font-semibold text-brand underline" href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->fullName() }}</a></td>
                        <td>{{ $enquiry->email }}<br>{{ $enquiry->phone }}</td>
                        <td>{{ $enquiry->package_name ?: $enquiry->form_name }}</td>
                        <td>{{ $enquiry->source }}</td>
                        <td><x-admin::status :value="$enquiry->status" /></td>
                        <td><x-admin::status :value="$enquiry->ghl_status" /></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No enquiries match.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $enquiries->links() }}</div>
</x-admin::layout>
