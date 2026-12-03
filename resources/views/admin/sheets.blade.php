@php
    $on = $sheets->enabled();
    $check = session('check');
    $newSecret = session('new_secret');
    $inSheet = $counts['synced'] ?? 0;
    $failed = $counts['failed'] ?? 0;
    $skipped = $counts['off'] ?? 0;
@endphp
<x-admin::layout title="Google Sheets">
    <section class="card space-y-3">
        <p class="flex flex-wrap items-center gap-2">
            @if ($on)
                <span class="badge badge-green">On: every enquiry is added to your Google Sheet</span>
            @elseif ($sheets->configured())
                <span class="badge badge-amber">Paused: enquiries are not being added</span>
            @else
                <span class="badge">Off: not connected yet</span>
            @endif
            <span class="text-sm text-slate-600">{{ $inSheet }} in the sheet · {{ $failed }} failed · {{ $skipped }} skipped</span>
        </p>
        <p class="text-sm text-slate-600">
            Every form on the site (the quiz, quote requests, questions and the contact form) uses the same pipeline, so once this is On they all add one row to your sheet, on its own tab:
            <b>Main Quiz</b>, <b>Get Quote / Instant Quote</b>, <b>Self Drive</b>, <b>Chauffeur Driven</b> or <b>Coach Tour</b>, each with the same columns,
            including the UTM parameters (utm_source, utm_medium, utm_campaign, utm_term, utm_content) and ad click ids (GCLID, GBRAID, WBRAID) of the first and the last visit.
            Enquiries are always saved here first: if Google is unreachable, nothing is lost and the visitor never sees an error.
        </p>
    </section>

    <form method="post" action="{{ route('admin.sheets.update') }}" class="card mt-4 space-y-4">
        @csrf @method('PUT')
        <h2 class="card-title">Connection</h2>

        <div>
            <x-admin::field name="sheets_url" label="Web app URL" type="url"
                            :help="$hasUrl ? 'A URL is saved ('.$sheets->urlMask().') and stored encrypted. Leave blank to keep it, or paste a new one to replace it.' : 'From Apps Script: Deploy > New deployment > Web app. It ends with /exec. Stored encrypted.'" />
            @if ($hasUrl)
                <x-admin::field name="forget_url" label="Remove the saved URL" type="checkbox" class="mt-2" />
            @endif
        </div>

        <div>
            <label class="label" for="f-sheets_secret">Secret key</label>
            <div class="flex gap-2">
                <input class="input flex-1" id="f-sheets_secret" type="password" name="sheets_secret" autocomplete="new-password"
                       placeholder="{{ $hasSecret ? 'A key is saved ('.$sheets->secretMask().')' : '' }}" @error('sheets_secret') aria-invalid="true" @enderror>
                <button class="btn" type="submit" form="generate-secret">Generate</button>
            </div>
            <p class="mt-1 text-xs text-slate-500">The same key must be pasted into the script (step 4). It stops anyone else from writing to your sheet. It is stored encrypted and never shown again, only its last 4 characters. Leave blank to keep the saved key.</p>
            @error('sheets_secret')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
            @if ($newSecret)
                <div class="mt-3 rounded-md border border-amber-300 bg-amber-50 p-3 text-sm">
                    <p class="font-semibold">Your new secret key (copy it into the script now; it will not be shown again):</p>
                    <code class="mt-1 block select-all break-all rounded bg-white px-2 py-1 font-mono">{{ $newSecret }}</code>
                </div>
            @endif
        </div>

        <div>
            <x-admin::field name="sheets_enabled" label="Send enquiries to Google Sheets" type="checkbox" :value="$sheets->switchedOn()" />
            <p class="mt-1 text-sm text-slate-600">Untick to pause the sync without losing your connection.</p>
        </div>

        <button class="btn btn-primary" type="submit">Save</button>
    </form>
    <form method="post" action="{{ route('admin.sheets.generate') }}" id="generate-secret">@csrf</form>

    <section class="card mt-4 space-y-4" aria-labelledby="catch-up">
        <h2 id="catch-up" class="card-title">Check and catch up</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <form method="post" action="{{ route('admin.sheets.test') }}">
                    @csrf
                    <button class="btn" type="submit">Send a test row</button>
                </form>
                <p class="mt-1 text-sm text-slate-600">Adds one line marked TEST on each tab so you can see the connection and every tab work. Delete those lines afterwards.</p>
            </div>
            <div>
                <form method="post" action="{{ route('admin.sheets.backfill') }}">
                    @csrf
                    <button class="btn" type="submit">Send past enquiries</button>
                </form>
                <p class="mt-1 text-sm text-slate-600">{{ $behind }} {{ \Illuminate\Support\Str::plural('enquiry', $behind) }} {{ $behind === 1 ? 'is' : 'are' }} not in the sheet yet (received before this was set up, or failed). Sends 25 at a time, oldest first: press again until none are left.</p>
            </div>
        </div>
        @if ($check)
            <p @class(['rounded-md border px-4 py-3', 'border-green-300 bg-green-50 text-green-900' => $check[0], 'border-red-300 bg-red-50 text-red-900' => ! $check[0]]) role="status">{{ $check[1] }}</p>
        @endif
        <p class="text-sm text-slate-600">An enquiry that failed can also be re-sent from its own page in <a class="underline" href="{{ route('admin.enquiries.index') }}">Enquiries</a> (Send to sheet). Sending the same enquiry twice updates its row, it never adds a duplicate.</p>
    </section>

    <section class="card mt-4 space-y-3" aria-labelledby="setup">
        <h2 id="setup" class="card-title">Set up your Google Sheet (about 5 minutes, once)</h2>
        <ol class="list-decimal space-y-2 pl-5 text-sm">
            <li>Go to <b>sheets.google.com</b> and create a blank spreadsheet. Name it, for example, "Dream Trips Scotland enquiries". Leave it empty: the five tabs and their header rows are added automatically.</li>
            <li>In the sheet, open <b>Extensions &gt; Apps Script</b>. Delete what is there.</li>
            <li>Copy the script below and paste it in.</li>
            <li>Press <b>Generate</b> above (or use your saved key) and paste the key between the quotes on the line <code>const SECRET = '…';</code>. Save the script.</li>
            <li><b>Deploy &gt; New deployment</b>, type <b>Web app</b>, Execute as <b>Me</b>, Who has access <b>Anyone</b>. Approve the permissions Google asks for.</li>
            <li>Copy the web app URL (it ends with <code>/exec</code>) into <b>Web app URL</b> above, tick <b>Send enquiries to Google Sheets</b> and <b>Save</b>.</li>
            <li>Press <b>Send a test row</b>, then <b>Send past enquiries</b>.</li>
        </ol>
        <p class="rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm"><b>Already set up with the earlier script?</b> Paste the script below over the old one (keep your secret key line), then <b>Deploy &gt; Manage deployments &gt; Edit &gt; Version: New version &gt; Deploy</b>. The web app address stays the same. Rows already in the old "Enquiries" tab stay there; to copy one into its new tab, open the enquiry and press <b>Send to sheet again</b>.</p>
        <details class="rounded-md bg-slate-50 px-4 py-3">
            <summary class="cursor-pointer font-semibold">The script to paste (Code.gs)</summary>
            <textarea class="input mt-3 h-72 w-full font-mono text-xs" readonly onclick="this.select()" aria-label="Apps Script code">{{ $script }}</textarea>
        </details>
        <details class="rounded-md bg-slate-50 px-4 py-3">
            <summary class="cursor-pointer font-semibold">The columns in the sheet ({{ count($columns) }})</summary>
            <p class="mt-2 text-sm">{{ implode(' · ', $columns) }}</p>
            <p class="mt-2 text-sm"><b>Which tab:</b> the hero survey goes to Main Quiz; an enquiry about a package goes to its tour type's tab; one sent from the Self Drive, Chauffeur Driven or Coach Tours pages (including Scotland Tours and Scotland and Ireland) goes to that tab; everything else, such as the Get Quote pop-up, the quote page and the contact form, goes to Get Quote / Instant Quote.</p>
            <p class="mt-2 text-xs text-slate-500">Keep "Enquiry ID" in column A: it is how a re-sent enquiry finds its row. Other columns can be moved, and new ones are added at the end.</p>
        </details>
    </section>
</x-admin::layout>
