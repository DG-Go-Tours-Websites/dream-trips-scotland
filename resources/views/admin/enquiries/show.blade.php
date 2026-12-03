@php
    $details = array_filter([
        'Email' => $enquiry->email,
        'Phone' => $enquiry->phone,
        'Form' => $enquiry->form_name,
        'Package' => $enquiry->package_name,
        'Preferred travel date' => $enquiry->travel_date?->format('j F Y'),
        'Time of year' => $enquiry->time_of_year,
        'People in group' => $enquiry->group_size,
        'Nights' => $enquiry->nights,
        'Second quote from a partner' => $enquiry->second_quote,
        'Special request' => $enquiry->special_request,
    ]);
    $evidence = [
        'Consent given' => $enquiry->consent ? 'Yes' : 'No',
        'When (UTC)' => $enquiry->consented_at?->format('j F Y, H:i:s'),
        'Wording version' => $enquiry->consent_version,
        'Exact wording shown' => $enquiry->consent_text,
        'IP address' => $enquiry->ip_address,
        'Browser' => $enquiry->user_agent,
        'Page' => $enquiry->page_url,
    ];
@endphp
<x-admin::layout :title="$enquiry->fullName()">
    <x-slot:actions>
        <a class="btn" href="{{ route('admin.enquiries.index') }}">Back to enquiries</a>
        <a class="btn btn-primary" href="mailto:{{ $enquiry->email }}">Email</a>
        <a class="btn" href="tel:{{ $enquiry->phone }}">Call</a>
    </x-slot:actions>

    <p class="mb-4 text-slate-600">Received {{ $enquiry->created_at->format('j F Y, H:i') }} UTC · <x-admin::status :value="$enquiry->status" /></p>

    <div class="grid items-start gap-4 lg:grid-cols-[2fr_1fr]">
        <div class="space-y-4">
            <section class="card">
                <h2 class="card-title">Enquiry</h2>
                <dl class="grid gap-x-4 gap-y-2 sm:grid-cols-[200px_1fr]">
                    @foreach ($details as $label => $value)
                        <dt class="font-semibold">{{ $label }}</dt><dd class="whitespace-pre-line break-words">{{ $value }}</dd>
                    @endforeach
                </dl>
            </section>

            @if ($enquiry->quiz_answers)
                <section class="card">
                    <h2 class="card-title">Survey answers</h2>
                    <dl class="grid gap-x-4 gap-y-2 sm:grid-cols-2">
                        @foreach ($enquiry->quiz_answers as $answer)
                            <dt class="font-semibold">{{ $answer['question'] }}</dt><dd>{{ $answer['answer'] }}</dd>
                        @endforeach
                    </dl>
                </section>
            @endif

            <section class="card">
                <h2 class="card-title">Consent evidence</h2>
                <dl class="grid gap-x-4 gap-y-2 sm:grid-cols-[200px_1fr]">
                    @foreach ($evidence as $label => $value)
                        <dt class="font-semibold">{{ $label }}</dt><dd class="break-words">{{ $value ?: '—' }}</dd>
                    @endforeach
                </dl>
            </section>

            <section class="card">
                <h2 class="card-title">Where they came from</h2>
                <div class="table-wrap">
                    <table class="table">
                        <thead><tr><th>Detail</th><th>First visit</th><th>Latest visit</th></tr></thead>
                        <tbody>
                            @foreach (\App\Support\Attribution::FIELDS as $field)
                                <tr>
                                    <td class="font-semibold">{{ $field }}</td>
                                    <td class="break-all">{{ $enquiry->first_touch[$field] ?? '—' }}</td>
                                    <td class="break-all">{{ $enquiry->last_touch[$field] ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="space-y-4">
            <section class="card">
                <h2 class="card-title">Status</h2>
                <form method="post" action="{{ route('admin.enquiries.update', $enquiry) }}" class="flex gap-2">
                    @csrf @method('PATCH')
                    <label class="grow"><span class="sr-only">Status</span>
                        <select class="input" name="status">
                            @foreach (\App\Models\Enquiry::STATUSES as $value => $label)
                                <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="btn btn-primary" type="submit">Save</button>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">Notes</h2>
                <form method="post" action="{{ route('admin.enquiries.notes', $enquiry) }}" class="space-y-2">
                    @csrf
                    <x-admin::field name="body" label="Add a note" type="textarea" required />
                    <button class="btn" type="submit">Add note</button>
                </form>
                <ul class="mt-4 space-y-3">
                    @foreach ($enquiry->notes as $note)
                        <li class="border-t border-slate-100 pt-3">
                            <p class="whitespace-pre-line">{{ $note->body }}</p>
                            <p class="mt-1 text-xs text-slate-500">{{ $note->author?->name ?? 'Removed user' }}, {{ $note->created_at->format('j M Y, H:i') }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="card">
                <h2 class="card-title">GoHighLevel</h2>
                <p><x-admin::status :value="$enquiry->ghl_status" /></p>
                @if ($enquiry->ghl_contact_id)
                    <p class="mt-2 break-all text-sm">Contact {{ $enquiry->ghl_contact_id }}, synced {{ $enquiry->ghl_synced_at?->format('j M Y, H:i') }}</p>
                @endif
                @if ($enquiry->ghl_error)
                    <p class="mt-2 break-words text-sm text-danger">{{ $enquiry->ghl_error }}</p>
                @endif
                @if ($ghlEnabled)
                    <form method="post" action="{{ route('admin.enquiries.sync', $enquiry) }}" class="mt-3">
                        @csrf
                        <button class="btn" type="submit">{{ $enquiry->ghl_status === 'synced' ? 'Send again' : 'Send now' }}</button>
                    </form>
                @else
                    <p class="mt-2 text-sm text-slate-500">The integration is off.</p>
                @endif
            </section>

            <section class="card">
                <h2 class="card-title">Google Sheet</h2>
                <p><x-admin::status :value="$enquiry->sheet_status" /></p>
                @if ($enquiry->sheet_synced_at)
                    <p class="mt-2 text-sm">Added {{ $enquiry->sheet_synced_at->format('j M Y, H:i') }}</p>
                @endif
                @if ($enquiry->sheet_error)
                    <p class="mt-2 break-words text-sm text-danger">{{ $enquiry->sheet_error }}</p>
                @endif
                @if ($sheetsEnabled)
                    <form method="post" action="{{ route('admin.enquiries.sheet', $enquiry) }}" class="mt-3">
                        @csrf
                        <button class="btn" type="submit">{{ $enquiry->sheet_status === 'synced' ? 'Send to sheet again' : 'Send to sheet' }}</button>
                    </form>
                @else
                    <p class="mt-2 text-sm text-slate-500">The Google Sheet is not connected.</p>
                @endif
            </section>

            <section class="card">
                <h2 class="card-title">Delete</h2>
                <p class="mb-3 text-sm text-slate-600">Deleting also removes the consent record. Do this only if required, for example at the person's request.</p>
                <form method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit" data-confirm="Delete this enquiry and its consent record? This cannot be undone.">Delete enquiry</button>
                </form>
            </section>
        </div>
    </div>
</x-admin::layout>
