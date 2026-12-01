<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * The consent wording shown beside the checkbox on every enquiry form.
 *
 * Do not edit TEXT without legal sign-off, and raise VERSION whenever it changes:
 * the wording and version are stored with each enquiry as evidence.
 */
class Consent
{
    public const VERSION = '2026-12-01';

    public const TEXT = 'I agree to the Terms and Conditions and Privacy Policy provided by [Company Name]. By providing my phone number, I consent to receive SMS messages from [Company Name] regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.';

    /** Plain text exactly as shown, with the legal company name filled in. */
    public static function text(): string
    {
        return str_replace('[Company Name]', (string) site('legal_name', site('brand_name')), self::TEXT);
    }

    /** The same wording with the two legal pages linked (opening in a new tab). */
    public static function html(): HtmlString
    {
        $html = e(self::text());

        foreach (['Terms and Conditions' => '/terms-and-conditions', 'Privacy Policy' => '/privacy-policy'] as $label => $url) {
            $html = preg_replace(
                '/'.preg_quote($label, '/').'/',
                '<a class="underline" href="'.$url.'" target="_blank" rel="noopener">'.$label.'</a>',
                $html,
                1,
            );
        }

        return new HtmlString($html);
    }
}
