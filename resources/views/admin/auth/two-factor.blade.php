@php $recovery = $errors->has('recovery_code'); @endphp
<x-admin::auth-shell title="Two-step check">
    <div data-two-factor data-recovery="{{ $recovery ? '1' : '0' }}">
        <h1 class="font-display text-4xl text-navy">Two-step check</h1>
        <p class="mt-2 text-slate-600" data-show="code">Open your authenticator app and enter the 6-digit code for {{ site('brand_name') }}.</p>
        <p class="mt-2 hidden text-slate-600" data-show="recovery">Enter one of the recovery codes you saved when you set up two-step sign-in. Each works once.</p>

        <form method="post" action="{{ route('admin.two-factor.verify') }}" class="mt-8 space-y-5" data-login>
            @csrf
            <div data-show="code">
                <label class="mb-1.5 block text-sm font-semibold text-navy" for="code">Code</label>
                <input class="h-12 w-full rounded-lg border border-slate-300 bg-white px-4 text-center text-2xl tracking-[0.4em] outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15 aria-[invalid=true]:border-danger"
                       id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="10" placeholder="000000" @unless ($recovery) autofocus @endunless
                       @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
                @error('code')<p id="code-error" class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="hidden" data-show="recovery">
                <label class="mb-1.5 block text-sm font-semibold text-navy" for="recovery_code">Recovery code</label>
                <input class="h-12 w-full rounded-lg border border-slate-300 bg-white px-4 text-base outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15 aria-[invalid=true]:border-danger"
                       id="recovery_code" name="recovery_code" autocomplete="off" placeholder="xxxxx-xxxxx" disabled
                       @error('recovery_code') aria-invalid="true" aria-describedby="recovery-error" @enderror>
                @error('recovery_code')<p id="recovery-error" class="mt-2 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
            </div>

            <button class="flex h-12 w-full items-center justify-center rounded-lg bg-brand text-base font-semibold text-white shadow-sm transition hover:bg-brand-dark disabled:cursor-wait disabled:opacity-70" type="submit">
                <span data-label>Verify and sign in</span>
            </button>
        </form>

        <p class="mt-6 text-sm">
            <button type="button" class="font-medium text-brand hover:underline" data-show="code" data-switch="recovery">Lost your phone? Use a recovery code</button>
            <button type="button" class="hidden font-medium text-brand hover:underline" data-show="recovery" data-switch="code">Use my authenticator app instead</button>
        </p>

        <p class="mt-10 border-t border-slate-200 pt-5 text-sm text-slate-500">
            <a href="{{ \App\Support\Security\LoginAddress::url() }}" class="font-medium text-brand hover:underline">&larr; Start again</a>
        </p>
    </div>
</x-admin::auth-shell>
