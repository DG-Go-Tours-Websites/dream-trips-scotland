<?php

namespace Tests\Concerns;

use App\Models\Setting;
use App\Support\Consent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/** Shared setup for tests that post the enquiry form. No request ever leaves the machine. */
trait SendsEnquiries
{
    protected const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    protected function prepareEnquiries(): void
    {
        $this->withoutVite();
        Mail::fake();
        Http::preventStrayRequests();
        config(['services.recaptcha.site_key' => 'test-site-key', 'services.recaptcha.secret_key' => 'test-secret']);

        Setting::create(['key' => 'legal_name', 'value' => 'Example Legal Ltd']);
        Setting::create(['key' => 'brand_name', 'value' => 'Example Brand']);
        Setting::create(['key' => 'notification_emails', 'value' => 'staff@example.com, sales@example.com']);
    }

    /** Google accepts any token except "bad". */
    protected function fakeRecaptcha(): array
    {
        return [self::VERIFY_URL => fn ($request) => Http::response(['success' => $request['response'] !== 'bad'])];
    }

    protected function enquiryData(array $changes = []): array
    {
        return $changes + [
            'uid' => 'contact',
            'form_name' => 'Contact page',
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'Ada@Example.com',
            'country_code' => 'US',
            'phone' => '(212) 555-0147',
            'travel_date' => now()->addMonths(3)->toDateString(),
            'consent' => '1',
            'consent_version' => Consent::VERSION,
            'g-recaptcha-response' => 'good',
            'website' => '',
        ];
    }

    /** An attribution cookie as the site writes it. */
    protected function touch(array $values): string
    {
        return json_encode($values + ['at' => now()->toIso8601String()]);
    }
}
