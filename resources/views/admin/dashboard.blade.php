<x-admin::layout title="Dashboard">
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach (['This week' => [$week, route('admin.enquiries.index', ['from' => now()->startOfWeek()->toDateString()])], 'New, not yet actioned' => [$new, route('admin.enquiries.index', ['status' => 'new'])], 'All enquiries' => [$total, route('admin.enquiries.index')]] as $label => [$number, $url])
            <a href="{{ $url }}" class="card block hover:border-brand">
                <p class="text-sm text-slate-600">{{ $label }}</p>
                <p class="mt-1 text-3xl font-bold">{{ $number }}</p>
            </a>
        @endforeach
    </div>

    @if ($warnings)
        <section class="card mt-4 border-amber-300 bg-amber-50" aria-labelledby="attention">
            <h2 id="attention" class="card-title">Needs attention</h2>
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($warnings as $warning)<li>{{ $warning }}</li>@endforeach
            </ul>
        </section>
    @endif

    <section class="card mt-4" aria-labelledby="recent">
        <h2 id="recent" class="card-title">Recent enquiries</h2>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Received (UTC)</th><th>Name</th><th>About</th><th>Source</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recent as $enquiry)
                        <tr>
                            <td class="whitespace-nowrap">{{ $enquiry->created_at->format('j M, H:i') }}</td>
                            <td><a class="font-semibold text-brand underline" href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->fullName() }}</a></td>
                            <td>{{ $enquiry->package_name ?: $enquiry->form_name }}</td>
                            <td>{{ $enquiry->source }}</td>
                            <td><x-admin::status :value="$enquiry->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-4 flex flex-wrap gap-2" aria-label="Quick links">
        <a class="btn" href="{{ route('admin.packages.create') }}">Add a package</a>
        <a class="btn" href="{{ route('admin.pages.index') }}">Edit pages</a>
        <a class="btn" href="{{ route('admin.quiz.index') }}">Edit the survey</a>
        <a class="btn" href="{{ route('admin.settings.edit') }}">Site settings</a>
    </section>
</x-admin::layout>
