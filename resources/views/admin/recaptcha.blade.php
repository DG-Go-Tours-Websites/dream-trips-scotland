@php
    $source = $recaptcha->source();
    $enabled = $recaptcha->enabled();
    $check = session('check');
@endphp
<x-admin::layout title="reCAPTCHA keys">
    <section class="card space-y-3">
        @if (! $enabled)
            <p><span class="badge badge-red">reCAPTCHA is switched off</span></p>
        @elseif ($source === 'saved')
            <p><span class="badge badge-green">Live keys in use (saved here)</span></p>
        @elseif ($source === 'env')
            <p><span class="badge badge-green">Live keys in use (from the server .env file)</span></p>
        @elseif ($source === 'test')
            <p><span class="badge badge-red">Google test keys in use</span></p>
        @else
            <p><span class="badge badge-red">No keys</span></p>
        @endif
        <p class="text-sm text-slate-600">
            If Google cannot be reached, the check fails closed: the enquiry is rejected, never let through.
            The switch below applies to every form on the site (the quiz, quote requests, questions and the contact form).
        </p>
        @if (! $enabled)
            <p class="text-sm text-red-800">Forms are accepting any visitor, robots included. Switch reCAPTCHA back on before the site goes live.</p>
        @elseif ($source === 'test')
            <p class="text-sm text-red-800">Google's test keys let every submission through. Add your own keys before launch.</p>
        @elseif ($source === 'none')
            <p class="text-sm text-red-800">Without keys, enquiry forms are switched off.</p>
        @endif
    </section>

    <form method="post" action="{{ route('admin.recaptcha.update') }}" class="card mt-4 space-y-4">
        @csrf @method('PUT')
        <h2 class="card-title">Your keys</h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin::field name="recaptcha_site_key" label="Site key" :value="$siteKey" help="The public key. Shown on the website." />
            <div>
                <x-admin::field name="recaptcha_secret" label="Secret key" type="password"
                                :help="$hasSecret ? 'A secret is saved ('.$mask.'). Leave blank to keep it, or paste a new one to replace it.' : 'Stored encrypted. It cannot be read back.'" />
                @if ($hasSecret)
                    <x-admin::field name="forget_secret" label="Remove the saved secret" type="checkbox" class="mt-2" />
                @endif
            </div>
        </div>

        <div>
            <x-admin::field name="recaptcha_enabled" label="Use reCAPTCHA on my forms" type="checkbox" :value="$enabled" />
            <p class="mt-1 text-sm text-slate-600">Untick only for testing. Without it, forms accept any visitor.</p>
        </div>

        <button class="btn btn-primary" type="submit">Save keys</button>

        <p class="text-sm text-slate-600">
            Leave both keys empty to use the keys in the server .env file (<code>RECAPTCHA_SITE_KEY</code> / <code>RECAPTCHA_SECRET_KEY</code>).
            Use a reCAPTCHA <b>v2 "I'm not a robot" checkbox</b> pair from <a class="underline" href="https://www.google.com/recaptcha/admin" target="_blank" rel="noopener">google.com/recaptcha/admin</a>.
        </p>
    </form>

    <section class="card mt-4 space-y-3" aria-labelledby="check-key">
        <h2 id="check-key" class="card-title">Check the secret key</h2>
        <p class="text-sm text-slate-600">Asks Google whether the secret key in use is recognised. Nothing is sent to your visitors and no enquiry is created.</p>
        <form method="post" action="{{ route('admin.recaptcha.check') }}">
            @csrf
            <button class="btn" type="submit">Test secret key</button>
        </form>
        @if ($check)
            <p @class(['rounded-md border px-4 py-3', 'border-green-300 bg-green-50 text-green-900' => $check[0], 'border-red-300 bg-red-50 text-red-900' => ! $check[0]]) role="status">
                {{ $check[1] }}
            </p>
        @endif
    </section>
</x-admin::layout>
