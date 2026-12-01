<x-admin::layout title="Enquiries">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.enquiries.export', $filters) }}">Export CSV</a>
    </x-slot:actions>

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
        <label><span class="label">From</span><input class="input" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></label>
        <label><span class="label">To</span><input class="input" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></label>
        <div class="flex gap-2 sm:col-span-3 lg:col-span-6">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.enquiries.index') }}">Clear</a>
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
