<x-admin::layout title="Security">
    @if (empty($settings->alertEmails()))
        <p class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900" role="alert">No alert email is set, so nobody will be told about repeated failed sign-ins. Add one below.</p>
    @endif

    <p class="mb-4 text-sm text-slate-600">{{ $lastHour }} failed {{ Str::plural('sign-in', $lastHour) }} in the last hour. Your address is <code>{{ $myIp }}</code>.</p>

    <form method="post" action="{{ route('admin.security.update') }}" class="space-y-4">
        @csrf @method('PUT')

        <section class="card space-y-4" aria-labelledby="bf">
            <h2 id="bf" class="card-title">Brute-force protection</h2>
            <p class="text-sm text-slate-600">An address that fails to sign in too many times is blocked for a while, and the alert email is told which address it was.</p>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-admin::field name="security_max_failures" label="Failed sign-ins allowed" type="number" :value="$settings->maxFailures()" required />
                <x-admin::field name="security_window_minutes" label="…within (minutes)" type="number" :value="$settings->windowMinutes()" required />
                <x-admin::field name="security_block_minutes" label="Block for (minutes)" type="number" :value="$settings->blockMinutes()" required />
            </div>
            <x-admin::field name="security_alert_email" label="Send alerts to" :value="implode(', ', $settings->alertEmails())" help="One or more email addresses, separated by commas. Blank uses the enquiry notification addresses. Alerts need working mail settings." />
            <x-admin::field name="security_allowlist" label="Never block these addresses" :value="implode(', ', $settings->allowlist())" help="Your office or home IP address, or a range such as 203.0.113.0/24. Separate with commas." />
        </section>

        <section class="card space-y-4" aria-labelledby="idle">
            <h2 id="idle" class="card-title">Automatic sign-out</h2>
            <p class="text-sm text-slate-600">Anyone signed in to the admin is signed out after this long without activity. A warning with a “Stay signed in” button appears {{ \App\Support\Security\SecuritySettings::IDLE_WARNING_SECONDS }} seconds before, and they return to the sign-in page. Anything not saved by then is lost.</p>
            <x-admin::field name="security_idle_minutes" label="Sign out after (minutes of inactivity)" type="number" :value="$settings->idleMinutes()" class="sm:max-w-xs"
                            :help="'Between '.\App\Support\Security\SecuritySettings::IDLE_MIN_MINUTES.' and '.$settings->idleMaxMinutes().' minutes. Each person’s timer restarts whenever they use the admin.'" />
        </section>

        <section class="card space-y-4" aria-labelledby="tn">
            <h2 id="tn" class="card-title">Shared threat network (AbuseIPDB)</h2>
            <p class="text-sm text-slate-600">Addresses that other websites have reported as attackers are refused at sign-in. Needs a free key from <a class="underline" href="https://www.abuseipdb.com/account/api" target="_blank" rel="noopener">abuseipdb.com</a>. If the service cannot be reached, normal sign-in carries on.</p>
            <x-admin::field name="threat_enabled" label="Use the threat network" type="checkbox" :value="$settings->threatEnabled()" />
            <div>
                <x-admin::field name="threat_api_key" label="AbuseIPDB key" type="password" :help="$hasKey ? 'A key is saved. Leave blank to keep it, or paste a new one.' : 'Stored encrypted. It cannot be read back.'" />
                @if ($hasKey)
                    <x-admin::field name="forget_threat_key" label="Remove the saved key" type="checkbox" class="mt-2" />
                @endif
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin::field name="threat_min_score" label="Refuse addresses scoring at least (1 to 100)" type="number" :value="$settings->threatMinScore()" required />
                <x-admin::field name="threat_report" label="Also report addresses we block to the network" type="checkbox" :value="$settings->threatReport()" class="self-end" />
            </div>
            <button class="btn" type="submit" formaction="{{ route('admin.security.threat.test') }}" formmethod="post" formnovalidate>Test the key</button>
        </section>

        <section class="card space-y-4" aria-labelledby="ls">
            <h2 id="ls" class="card-title">Sign-in address and two-step rule</h2>
            <x-admin::field name="admin_login_path" label="Secret sign-in address" :value="$settings->loginPath()"
                            help="Letters, numbers and hyphens, such as team-entrance-7. Once set, /admin/login and the admin pages show a plain 404 to anyone not signed in. Current address: {{ $loginUrl }}" />
            <p class="text-sm text-slate-600">Write the new address down before you save. If it is lost, run <code>php artisan admin:reset-security</code> on the server.</p>
            <div>
                <x-admin::field name="security_require_2fa" label="Everyone must use an authenticator app or a passkey" type="checkbox" :value="$settings->requireTwoFactor()" />
                @error('security_require_2fa')<p class="mt-1 text-sm text-red-800">{{ $message }}</p>@enderror
                <p class="mt-1 text-sm text-slate-600">People without one are sent to My account until they set it up.</p>
            </div>
        </section>

        <button class="btn btn-primary" type="submit">Save security settings</button>
    </form>

    <section class="card mt-6 space-y-4" aria-labelledby="bl">
        <h2 id="bl" class="card-title">Blocked addresses</h2>
        @if ($blocked->isEmpty())
            <p class="text-sm text-slate-600">None right now.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Address</th><th>Why</th><th>Until (UTC)</th><th><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>
                        @foreach ($blocked as $row)
                            <tr>
                                <td><code>{{ $row->ip }}</code></td>
                                <td>{{ ucfirst($row->source) }}@if ($row->reason) · {{ $row->reason }}@endif @if ($row->attempts) · {{ $row->attempts }} {{ Str::plural('attempt', $row->attempts) }}@endif</td>
                                <td>{{ $row->blocked_until?->format('j M Y, H:i') ?? 'Until removed' }}</td>
                                <td>
                                    <form method="post" action="{{ route('admin.security.unblock', $row) }}" class="flex justify-end">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-small" type="submit">Unblock</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <form method="post" action="{{ route('admin.security.block') }}" class="grid gap-3 sm:grid-cols-[1fr_2fr_auto] sm:items-end">
            @csrf
            <x-admin::field name="ip" label="Block an address" required />
            <x-admin::field name="reason" label="Note (optional)" />
            <button class="btn" type="submit">Block</button>
        </form>
    </section>

    <section class="card mt-4 space-y-3" aria-labelledby="ra">
        <h2 id="ra" class="card-title">Recent sign-in attempts</h2>
        @if ($attempts->isEmpty())
            <p class="text-sm text-slate-600">No attempts recorded yet.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>When (UTC)</th><th>Address</th><th>Account</th><th>Step</th><th>Result</th></tr></thead>
                    <tbody>
                        @foreach ($attempts as $attempt)
                            <tr>
                                <td>{{ $attempt->created_at->format('j M, H:i:s') }}</td>
                                <td><code>{{ $attempt->ip }}</code></td>
                                <td class="break-all">{{ $attempt->email ?? '—' }}</td>
                                <td>{{ str_replace('_', ' ', $attempt->method) }}</td>
                                <td>@if ($attempt->successful)<span class="badge badge-green">Signed in</span>@else<span class="badge badge-red">Failed</span>@endif</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-admin::layout>
