<x-admin::auth-shell title="Sign in">
    <h1 class="font-display text-4xl text-navy">Welcome back</h1>
    <p class="mt-2 text-slate-600">Sign in to the {{ site('brand_name') }} admin.</p>

    @if (session('status'))
        <p class="mt-6 rounded-lg border border-green-200 bg-green-50 p-3 text-green-900" role="status">{{ session('status') }}</p>
    @endif
    @if (session('notice'))
        <p class="mt-6 rounded-lg border border-amber-300 bg-amber-50 p-3 text-amber-900" role="status">{{ session('notice') }}</p>
    @endif
    @if (session('error'))
        <p class="mt-6 rounded-lg border border-red-200 bg-red-50 p-3 text-red-900" role="alert">{{ session('error') }}</p>
    @endif

    <form method="post" action="{{ \App\Support\Security\LoginAddress::url() }}" class="mt-8 space-y-5" data-login>
        @csrf
        <div>
            <label class="mb-1.5 block text-sm font-semibold text-navy" for="email">Email</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <input class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-11 pr-3 text-base outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15 aria-[invalid=true]:border-danger"
                       id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" required autofocus
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="mt-2 flex items-start gap-1.5 text-sm text-danger" role="alert">
                    <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>{{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-semibold text-navy" for="password">Password</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                <input class="h-12 w-full rounded-lg border border-slate-300 bg-white pl-11 pr-12 text-base outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15"
                       id="password" type="password" name="password" placeholder="Your password" autocomplete="current-password" required>
                <button type="button" id="toggle-password" class="absolute right-1.5 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-navy" aria-label="Show password" aria-pressed="false">
                    <svg data-eye class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg data-eye-off class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3l18 18M10.6 5.1A9.8 9.8 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4M6.5 6.6C3.6 8.5 2 12 2 12s3.6 7 10 7a9.9 9.9 0 0 0 4.2-.9M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
        </div>

        <label class="flex cursor-pointer items-center gap-2.5 text-slate-700">
            <input type="checkbox" name="remember" value="1" class="size-4 rounded accent-[#046cac]"> Keep me signed in
        </label>

        <button class="flex h-12 w-full items-center justify-center rounded-lg bg-brand text-base font-semibold text-white shadow-sm transition hover:bg-brand-dark disabled:cursor-wait disabled:opacity-70" type="submit">
            <span data-label>Sign in</span>
        </button>
    </form>
    <div class="mt-6" data-passkey-box hidden>
        <div class="mb-4 flex items-center gap-3 text-xs uppercase tracking-wider text-slate-400"><span class="h-px flex-1 bg-slate-200"></span>or<span class="h-px flex-1 bg-slate-200"></span></div>
        <button type="button" id="passkey-login" class="flex h-12 w-full items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white text-base font-semibold text-navy transition hover:bg-slate-50 disabled:cursor-wait disabled:opacity-70"
                data-options="{{ route('admin.passkey.options') }}" data-login="{{ route('admin.passkey.login') }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 6-6h2M16 14v7m0-4h3m-3 3h2"/></svg>
            <span data-label>Sign in with a passkey</span>
        </button>
        <p id="passkey-error" class="mt-2 hidden text-sm text-danger" role="alert"></p>
    </div>

    <p class="mt-10 flex items-center justify-between border-t border-slate-200 pt-5 text-sm text-slate-500">
        <a href="/" class="font-medium text-brand hover:underline">&larr; Back to the website</a>
        <span>Staff only</span>
    </p>
</x-admin::auth-shell>
