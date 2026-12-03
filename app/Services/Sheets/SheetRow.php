<?php

namespace App\Services\Sheets;

use App\Models\Enquiry;
use App\Models\Package;
use App\Support\Attribution;

/**
 * One enquiry as a row of the Google Sheet. Rows are sent keyed by column name, so the script can
 * add new columns at the end and put each value in the right place even if columns were reordered.
 * The first column (Enquiry ID) is how the script finds a row to update instead of adding a duplicate.
 */
final class SheetRow
{
    /** The sheet's tabs, in order. Every enquiry goes to exactly one. */
    public const TABS = ['Main Quiz', 'Get Quote / Instant Quote', 'Self Drive', 'Chauffeur Driven', 'Coach Tour'];

    /** Tour type (or tour page) address => tab. The two coach pages for Scotland and for Scotland and Ireland count as Coach Tour. */
    private const TOUR_TABS = [
        'self-drive' => 'Self Drive',
        'private-escorted' => 'Chauffeur Driven',
        'coach-tours' => 'Coach Tour', 'scotland-tour' => 'Coach Tour', 'scotland-and-ireland' => 'Coach Tour',
    ];

    /**
     * Which tab an enquiry belongs in: the hero survey goes to Main Quiz; an enquiry about a package
     * goes to its tour type's tab; one sent from a tour page (Self Drive, Chauffeur Driven, Coach Tours)
     * goes to that tour's tab; everything else (header, pop-up, contact, quote page) to Get Quote / Instant Quote.
     */
    public static function tab(Enquiry $enquiry): string
    {
        if ($enquiry->form_name === 'Hero quiz') {
            return 'Main Quiz';
        }

        $slug = $enquiry->package_id ? Package::with('tourType')->find($enquiry->package_id)?->tourType?->slug : null;
        $slug ??= trim((string) parse_url((string) $enquiry->page_url, PHP_URL_PATH), '/');

        return self::TOUR_TABS[$slug] ?? 'Get Quote / Instant Quote';
    }

    /** Tracking value on the enquiry => column label. Each has a "(first visit)" and a "(last visit)" column. */
    private const TRACKING = [
        'utm_source' => 'utm_source', 'utm_medium' => 'utm_medium', 'utm_campaign' => 'utm_campaign',
        'utm_term' => 'utm_term', 'utm_content' => 'utm_content',
        'gclid' => 'GCLID', 'gbraid' => 'GBRAID', 'wbraid' => 'WBRAID',
        'referrer' => 'Referrer', 'landing_page' => 'Landing page',
    ];

    /** @return list<string> the column labels, in order */
    public static function header(): array
    {
        $columns = [
            'Enquiry ID', 'Received (UTC)', 'Form', 'Package', 'Tour type',
            'First name', 'Last name', 'Email', 'Phone', 'Country',
            'Preferred travel date', 'Time of year', 'Group size', 'Nights', 'Second quote', 'Special request',
            'Survey answers', 'Consent given', 'Consent time (UTC)', 'Consent version', 'Page',
        ];
        foreach (['first visit', 'last visit'] as $touch) {
            foreach (self::TRACKING as $label) {
                $columns[] = "{$label} ({$touch})";
            }
        }

        return $columns;
    }

    /** @return array<string, string> column label => value */
    public static function for(Enquiry $enquiry): array
    {
        $answers = collect($enquiry->quiz_answers ?? [])->map(fn ($a) => ($a['question'] ?? '').': '.($a['answer'] ?? ''))->implode("\n");
        $tourType = $enquiry->package_id ? Package::with('tourType')->find($enquiry->package_id)?->tourType?->name : null;

        $row = [
            'Enquiry ID' => (string) $enquiry->id,
            'Received (UTC)' => $enquiry->created_at?->format('Y-m-d H:i'),
            'Form' => $enquiry->form_name,
            'Package' => $enquiry->package_name,
            'Tour type' => $tourType,
            'First name' => $enquiry->first_name,
            'Last name' => $enquiry->last_name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Country' => $enquiry->phone_country,
            'Preferred travel date' => $enquiry->travel_date?->toDateString(),
            'Time of year' => $enquiry->time_of_year,
            'Group size' => $enquiry->group_size,
            'Nights' => $enquiry->nights,
            'Second quote' => $enquiry->second_quote,
            'Special request' => $enquiry->special_request,
            'Survey answers' => $answers,
            'Consent given' => $enquiry->consent ? 'Yes' : 'No',
            'Consent time (UTC)' => $enquiry->consented_at?->format('Y-m-d H:i:s'),
            'Consent version' => $enquiry->consent_version,
            'Page' => $enquiry->page_url,
        ];

        foreach (['first' => 'first visit', 'last' => 'last visit'] as $key => $touch) {
            $data = array_intersect_key(($key === 'first' ? $enquiry->first_touch : $enquiry->last_touch) ?? [], array_flip(Attribution::FIELDS));
            foreach (self::TRACKING as $field => $label) {
                $row["{$label} ({$touch})"] = $data[$field] ?? '';
            }
        }

        // "_tab" is not a column: it tells the script which tab the row goes in.
        return array_map(self::cell(...), $row) + ['_tab' => self::tab($enquiry)];
    }

    /**
     * A value that starts like a formula (=, +, -, @) is stored as text: visitors' input must never
     * run as a formula in the sheet. A leading apostrophe makes Google Sheets keep it as text.
     */
    public static function cell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@'], true) ? "'".$value : $value;
    }
}
