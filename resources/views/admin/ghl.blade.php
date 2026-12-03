@php
    $source = $ghl->source();
    $on = $ghl->enabled();
    $check = session('check');
@endphp
<x-admin::layout title="GoHighLevel integration">
    <section class="card space-y-3">
        <p class="flex flex-wrap items-center gap-2">
            @if ($on)
                <span class="badge badge-green">On: enquiries are sent to GoHighLevel</span>
                <span class="text-sm text-slate-600">
                    @if ($source === 'saved') Credentials saved here (the token is stored encrypted). @else Credentials come from the server .env file. @endif
                </span>
            @elseif ($ghl->configured())
                <span class="badge badge-amber">Paused: enquiries are not being sent</span>
                <span class="text-sm text-slate-600">Credentials are saved; tick "Send enquiries to GoHighLevel" to resume.</span>
            @else
                <span class="badge">Off: no credentials</span>
                <span class="text-sm text-slate-600">Add a Location ID and an API token below.</span>
            @endif
        </p>
        <p class="text-sm text-slate-600">
            Every form on the site (the quiz, quote requests, questions and the contact form) uses the same pipeline, so once this is On they all send their enquiries to GoHighLevel.
            Enquiries are always saved here first: if GoHighLevel is off or fails, nothing is lost and the enquiry is never blocked.
        </p>
        <p class="text-sm">
            Sent: <b>{{ $counts['synced'] ?? 0 }}</b> · Waiting: <b>{{ $counts['pending'] ?? 0 }}</b> · Failed: <b>{{ $counts['failed'] ?? 0 }}</b>
        </p>
    </section>

    <form method="post" action="{{ route('admin.ghl.update') }}" class="card mt-4 space-y-4">
        @csrf @method('PUT')
        <h2 class="card-title">Connection details</h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin::field name="ghl_location_id" label="Location ID" :value="$locationId"
                            help="GoHighLevel > Settings > Business Profile (or the Location ID in the sub-account URL)." />
            <div>
                <x-admin::field name="ghl_api_token" label="API token (Private Integration token)" type="password"
                                :help="$hasToken ? 'A token is saved ('.$mask.'). Leave blank to keep it, or paste a new one to replace it.' : 'Stored encrypted. It cannot be read back.'" />
                @if ($hasToken)
                    <x-admin::field name="forget_token" label="Remove the saved token" type="checkbox" class="mt-2" />
                @endif
            </div>
        </div>

        <div>
            <x-admin::field name="ghl_enabled" label="Send enquiries to GoHighLevel" type="checkbox" :value="$ghl->switchedOn()" />
            <p class="mt-1 text-sm text-slate-600">Untick to pause the sync without losing your credentials.</p>
        </div>

        <button class="btn btn-primary" type="submit">Save</button>
        <p class="text-sm text-slate-600">Leave both empty to use <code>GHL_LOCATION_ID</code> / <code>GHL_API_TOKEN</code> from the server .env file.</p>
    </form>

    <section class="card mt-4 space-y-4" aria-labelledby="check-prepare">
        <h2 id="check-prepare" class="card-title">Check and prepare</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <form method="post" action="{{ route('admin.ghl.test') }}">
                    @csrf
                    <button class="btn" type="submit">Test connection</button>
                </form>
                <p class="mt-1 text-sm text-slate-600">Checks the token and Location ID and that the {{ $fieldCount }} custom fields exist. Creates nothing and sends no contact.</p>
            </div>
            <div>
                <form method="post" action="{{ route('admin.ghl.setup') }}">
                    @csrf
                    <button class="btn" type="submit">Create missing custom fields</button>
                </form>
                <p class="mt-1 text-sm text-slate-600">Adds the {{ $fieldCount }} fields enquiries use (quiz answers, consent, tracking). Safe to repeat. Do not rename them in GoHighLevel.</p>
            </div>
        </div>

        @if ($check)
            <p @class(['rounded-md border px-4 py-3', 'border-green-300 bg-green-50 text-green-900' => $check[0], 'border-red-300 bg-red-50 text-red-900' => ! $check[0]]) role="status">
                {{ $check[1] }}
            </p>
            @if (! empty($check[2]))
                <ul class="space-y-1 text-sm">
                    @foreach ($check[2] as [$ok, $line])
                        <li class="flex gap-2"><span aria-hidden="true" @class(['font-bold', 'text-green-700' => $ok === true, 'text-red-700' => $ok === false, 'text-amber-700' => $ok === null])>{{ $ok === true ? '✓' : ($ok === false ? '✗' : '!') }}</span><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
            @endif
        @endif

        <details class="rounded-md bg-slate-50 px-4 py-3">
            <summary class="cursor-pointer font-semibold">Which permissions does the token need?</summary>
            <p class="mt-2 text-sm">In the sub-account open <b>Settings &gt; Private Integrations</b>, create an integration and give it these scopes:</p>
            <ul class="mt-2 list-disc pl-5 text-sm">
                <li><code>contacts.readonly</code>: find an existing contact by email</li>
                <li><code>contacts.write</code>: create or update the contact and add tags</li>
                <li><code>locations.readonly</code>: read the sub-account name</li>
                <li><code>locations/customFields.readonly</code>: list the custom fields</li>
                <li><code>locations/customFields.write</code>: create the missing custom fields</li>
            </ul>
        </details>

        <p class="text-sm text-slate-600">Enquiries that arrived while this was off stay in <a class="underline" href="{{ route('admin.enquiries.index') }}">Enquiries</a>; open one and press Send now to send it.</p>
    </section>
</x-admin::layout>
