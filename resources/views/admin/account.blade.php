<x-admin::layout title="My account">
    <section class="card space-y-4" aria-labelledby="pw">
        <h2 id="pw" class="card-title">Password</h2>
        <form method="post" action="{{ route('admin.account.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid gap-4 sm:grid-cols-3">
                <x-admin::field name="current_password" label="Current password" type="password" required />
                <x-admin::field name="password" label="New password" type="password" required />
                <x-admin::field name="password_confirmation" label="New password again" type="password" required />
            </div>
            <p class="text-sm text-slate-600">{{ \App\Support\Security\PasswordPolicy::HINT }}</p>
            <button class="btn btn-primary" type="submit">Change password</button>
        </form>
    </section>

    <section class="card mt-4 space-y-4" id="two-step" aria-labelledby="ts">
        <h2 id="ts" class="card-title">Two-step sign-in (authenticator app)</h2>

        @if ($recoveryCodes)
            <div class="rounded-md border border-amber-300 bg-amber-50 p-4" role="alert">
                <p class="font-semibold">Save these recovery codes now. They are shown only once.</p>
                <p class="text-sm">Each code works one time if you lose your phone. Keep them somewhere safe, away from this computer.</p>
                <ul class="mt-3 grid gap-1 font-mono sm:grid-cols-2">
                    @foreach ($recoveryCodes as $code)
                        <li>{{ $code }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($user->hasTwoFactor())
            <p><span class="badge badge-green">On</span> You enter a code from your app after your password. {{ $codesLeft }} recovery {{ Str::plural('code', $codesLeft) }} left.</p>
            <div class="grid gap-6 md:grid-cols-2">
                <form method="post" action="{{ route('admin.account.two-factor.codes') }}" class="space-y-3">
                    @csrf
                    <x-admin::field name="password" label="Your password" type="password" required help="Makes 8 new recovery codes. The old ones stop working." />
                    <button class="btn" type="submit">Make new recovery codes</button>
                </form>
                <form method="post" action="{{ route('admin.account.two-factor.disable') }}" class="space-y-3">
                    @csrf @method('DELETE')
                    <x-admin::field name="password" label="Your password" type="password" required help="Switches two-step sign-in off for your account." />
                    <button class="btn btn-danger" type="submit" data-confirm="Switch off two-step sign-in?">Turn off two-step sign-in</button>
                </form>
            </div>
        @elseif ($setupSecret)
            <ol class="list-decimal space-y-2 pl-5 text-sm">
                <li>Open an authenticator app (Google Authenticator, Microsoft Authenticator, 1Password, Authy…).</li>
                <li>Scan this code, or type the key in by hand.</li>
                <li>Enter the 6 digit code the app shows.</li>
            </ol>
            <div class="flex flex-wrap items-start gap-6">
                <div class="size-48 rounded-md border border-slate-200 bg-white p-2" role="img" aria-label="QR code for your authenticator app">{!! $qr !!}</div>
                <div class="space-y-3">
                    <p class="text-sm">Key: <code class="break-all font-mono">{{ trim(chunk_split($setupSecret, 4, ' ')) }}</code></p>
                    <form method="post" action="{{ route('admin.account.two-factor.confirm') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="label" for="code">6 digit code</label>
                            <input class="input w-40" id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus>
                            @error('code')<p class="mt-1 text-sm text-red-800">{{ $message }}</p>@enderror
                        </div>
                        <button class="btn btn-primary" type="submit">Turn on</button>
                    </form>
                    <form method="post" action="{{ route('admin.account.two-factor.cancel') }}">
                        @csrf @method('DELETE')
                        <button class="underline text-sm" type="submit">Cancel</button>
                    </form>
                </div>
            </div>
        @else
            <p><span class="badge badge-amber">Off</span> Add a second step so a stolen password is not enough to get in.</p>
            <form method="post" action="{{ route('admin.account.two-factor.start') }}">
                @csrf
                <button class="btn btn-primary" type="submit">Set up an authenticator app</button>
            </form>
        @endif
    </section>

    <section class="card mt-4 space-y-4" id="passkeys" aria-labelledby="pk">
        <h2 id="pk" class="card-title">Passkeys</h2>
        <p class="text-sm text-slate-600">A passkey lets you sign in with your fingerprint, face, screen lock or a security key, with no password to type. It is one of the two ways to meet a "two-step required" rule.</p>

        @if ($user->passkeys->isNotEmpty())
            <ul class="divide-y divide-slate-200 rounded-md border border-slate-200">
                @foreach ($user->passkeys as $passkey)
                    <li class="flex flex-wrap items-center justify-between gap-2 p-3">
                        <span>
                            <span class="font-semibold">{{ $passkey->name }}</span>
                            <span class="block text-sm text-slate-600">Added {{ $passkey->created_at->format('j M Y') }} · {{ $passkey->last_used_at ? 'last used '.$passkey->last_used_at->format('j M Y, H:i') : 'never used' }}</span>
                        </span>
                        <form method="post" action="{{ route('admin.account.passkeys.destroy', $passkey) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-small btn-danger" type="submit" data-confirm="Remove the passkey “{{ $passkey->name }}”?">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif

        <p data-passkey-unsupported class="text-sm text-slate-600">Passkeys need JavaScript and a recent browser on a secure (https) address.</p>
        <form hidden data-passkey-form data-options="{{ route('admin.account.passkeys.options') }}" data-store="{{ route('admin.account.passkeys.store') }}" class="space-y-3">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin::field name="name" label="Name this passkey" help="For example “Work laptop” or “iPhone”." required />
                <x-admin::field name="password" label="Your password" type="password" required />
            </div>
            <p data-passkey-message hidden class="rounded-md border border-red-300 bg-red-50 px-4 py-3 text-red-900" role="alert"></p>
            <button class="btn btn-primary" type="submit">Add a passkey</button>
        </form>
    </section>

    @vite('resources/js/admin-account.js')
</x-admin::layout>
