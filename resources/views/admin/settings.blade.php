@php $value = fn (string $key) => $settings[$key] ?? null; @endphp
<x-admin::layout title="Site settings">
    <form method="post" action="{{ route('admin.settings.update') }}" class="space-y-4">
        @csrf @method('PUT')

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Company</h2>
            <x-admin::field name="brand_name" label="Brand name" :value="$value('brand_name')" required />
            <x-admin::field name="legal_name" label="Legal company name" :value="$value('legal_name')" required help="Used in the consent wording and legal pages." />
            <x-admin::field name="phone" label="Phone" :value="$value('phone')" required />
            <x-admin::field name="email" label="Public email" type="email" :value="$value('email')" required />
            <x-admin::field name="address" label="Address" :value="$value('address')" class="sm:col-span-2" />
            <x-admin::field name="footer_text" label="Footer line" :value="$value('footer_text')" class="sm:col-span-2" />
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Logo and icon</h2>
            <x-admin::field name="logo_media_id" label="Logo (header)" type="media" :value="$value('logo_media_id')" />
            <x-admin::field name="footer_logo_media_id" label="Logo (footer)" type="media" :value="$value('footer_logo_media_id')" />
            <x-admin::field name="favicon_media_id" label="Browser tab icon" type="media" :value="$value('favicon_media_id')" help="A square image. Blank keeps the current icon." />
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Social profiles</h2>
            @foreach (['facebook_url' => 'Facebook', 'instagram_url' => 'Instagram', 'pinterest_url' => 'Pinterest', 'youtube_url' => 'YouTube'] as $key => $label)
                <x-admin::field :name="$key" :label="$label" type="url" :value="$value($key)" />
            @endforeach
        </section>

        <section class="card space-y-4">
            <h2 class="card-title">Enquiries</h2>
            <x-admin::field name="notification_emails" label="Send new enquiries to" :value="$value('notification_emails')" help="One or more email addresses, separated by commas." />
        </section>

        <section class="card space-y-4">
            <h2 class="card-title">Search engines and sharing</h2>
            <x-admin::field name="default_seo_title" label="Default search title" :value="$value('default_seo_title')" required />
            <x-admin::field name="default_meta_description" label="Default search description" type="textarea" :value="$value('default_meta_description')" required />
            <x-admin::field name="default_social_media_id" label="Default sharing image" type="media" :value="$value('default_social_media_id')" />
        </section>

        <section class="card grid gap-4 sm:grid-cols-2">
            <h2 class="card-title sm:col-span-2">Tracking and spam protection</h2>
            <x-admin::field name="gtm_id" label="Google Tag Manager ID" :value="$value('gtm_id')" help="GTM-XXXXXXX. Tags load only when this is set." class="sm:col-span-2" />
            <x-admin::field name="recaptcha_site_key" label="reCAPTCHA v2 site key" :value="$value('recaptcha_site_key')" />
            <x-admin::field name="recaptcha_secret" label="reCAPTCHA v2 secret key" type="password"
                            :help="! empty($settings['recaptcha_secret_key']) ? 'A secret is saved. Leave blank to keep it.' : 'Stored encrypted. It cannot be read back.'" />
            <p class="text-sm sm:col-span-2">
                @if ($recaptcha->usesTestKeys())
                    <span class="badge badge-red">Test keys in use</span> Every submission passes the robot check.
                @elseif ($recaptcha->siteKey())
                    <span class="badge badge-green">Keys set</span> Send a test enquiry after changing them.
                @else
                    <span class="badge badge-red">No keys</span> Enquiry forms are switched off.
                @endif
            </p>
            @if (! empty($settings['recaptcha_site_key']))
                <x-admin::field name="forget_recaptcha" label="Remove the saved keys and use the ones in .env" type="checkbox" class="sm:col-span-2" />
            @endif
        </section>

        <button class="btn btn-primary" type="submit">Save settings</button>
    </form>

    <section class="card mt-4" aria-labelledby="ghl">
        <h2 id="ghl" class="card-title">GoHighLevel</h2>
        @if ($ghlEnabled)
            <p><span class="badge badge-green">On</span> Sub-account {{ $ghlLocation }}</p>
        @else
            <p><span class="badge">Off</span> Add <code>GHL_API_TOKEN</code> and <code>GHL_LOCATION_ID</code> to the server's <code>.env</code> file. They are never entered here.</p>
        @endif
        <p class="mt-3">
            Synced: <b>{{ $ghlCounts['synced'] ?? 0 }}</b> · Waiting: <b>{{ $ghlCounts['pending'] ?? 0 }}</b> · Failed: <b>{{ $ghlCounts['failed'] ?? 0 }}</b>
        </p>
        <p class="mt-2 text-sm text-slate-600">Setup commands: <code>php artisan ghl:setup</code> then <code>php artisan ghl:test</code>.</p>
    </section>
</x-admin::layout>
