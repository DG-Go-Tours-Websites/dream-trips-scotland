<?php

namespace App\Services\Ghl;

use App\Models\Enquiry;
use App\Models\QuizStep;
use App\Support\Attribution;
use Illuminate\Support\Str;

/**
 * Every GoHighLevel custom field the site writes. Fields are matched by exact name, so they
 * may be moved into folders in GoHighLevel but must not be renamed.
 * "php artisan ghl:setup" creates any that are missing.
 */
final class GhlFields
{
    public const TRAVEL_DATE = 'Preferred Travel Date';

    public const SECOND_QUOTE = 'Second Quote Preference';

    public const SPECIAL_REQUEST = 'Special Request';

    public const PACKAGE = 'Package';

    public const TIME_OF_YEAR = 'Time Of Year';

    public const GROUP_SIZE = 'Group Size';

    public const NIGHTS = 'Nights';

    public const CONSENT_GIVEN = 'Consent Given';

    public const CONSENT_TIMESTAMP = 'Consent Timestamp';

    public const CONSENT_VERSION = 'Consent Text Version';

    public const QUIZ_ALL = 'Quiz Answers';

    /** Tracking value on the enquiry => GoHighLevel name; each gets a "_first" and "_last" field. */
    private const TRACKING = [
        'utm_source' => 'utm_source', 'utm_medium' => 'utm_medium', 'utm_campaign' => 'utm_campaign',
        'utm_term' => 'utm_term', 'utm_content' => 'utm_content', 'gclid' => 'gclid', 'gbraid' => 'gbraid',
        'wbraid' => 'wbraid', 'referrer' => 'referrer', 'landing_page' => 'landing_page_url', 'form_name' => 'form_name',
    ];

    private const LARGE = [self::SPECIAL_REQUEST, self::QUIZ_ALL];

    /** The field holding one survey answer. Built from the step key, so rewording a question is safe. */
    public static function quiz(string $key): string
    {
        return 'Quiz - '.Str::headline($key);
    }

    /** @return array<string, string> field name => GoHighLevel data type */
    public static function definitions(): array
    {
        $names = [
            self::TRAVEL_DATE, self::SECOND_QUOTE, self::SPECIAL_REQUEST, self::PACKAGE, self::TIME_OF_YEAR,
            self::GROUP_SIZE, self::NIGHTS, self::CONSENT_GIVEN, self::CONSENT_TIMESTAMP, self::CONSENT_VERSION, self::QUIZ_ALL,
        ];

        foreach (QuizStep::orderBy('sort_order')->pluck('key') as $key) {
            $names[] = self::quiz($key);
        }

        foreach (['first', 'last'] as $touch) {
            foreach (self::TRACKING as $name) {
                $names[] = "{$name}_{$touch}";
            }
        }

        return array_combine($names, array_map(
            fn ($name) => in_array($name, self::LARGE, true) || str_starts_with($name, 'referrer_') || str_starts_with($name, 'landing_page_url_')
                ? 'LARGE_TEXT'
                : 'TEXT',
            $names,
        ));
    }

    /** What this enquiry says about the contact. Empty values are left out so they erase nothing. */
    public static function details(Enquiry $enquiry): array
    {
        $values = [
            self::TRAVEL_DATE => $enquiry->travel_date?->toDateString(),
            self::SECOND_QUOTE => $enquiry->second_quote,
            self::SPECIAL_REQUEST => $enquiry->special_request,
            self::PACKAGE => $enquiry->package_name,
            self::TIME_OF_YEAR => $enquiry->time_of_year,
            self::GROUP_SIZE => $enquiry->group_size,
            self::NIGHTS => $enquiry->nights,
            self::CONSENT_GIVEN => $enquiry->consent ? 'Yes' : 'No',
            self::CONSENT_TIMESTAMP => $enquiry->consented_at?->toIso8601String(),
            self::CONSENT_VERSION => $enquiry->consent_version,
        ];

        $answers = $enquiry->quiz_answers ?? [];
        foreach ($answers as $answer) {
            $values[self::quiz($answer['key'])] = $answer['answer'];
        }
        $values[self::QUIZ_ALL] = implode("\n", array_map(fn ($a) => "{$a['question']} {$a['answer']}", $answers));

        return array_filter($values, fn ($value) => filled($value));
    }

    /**
     * Tracking fields for "first" or "last". Every field is present, blank when unknown,
     * so the latest values never carry over from an earlier visit.
     */
    public static function tracking(Enquiry $enquiry, string $touch): array
    {
        $data = ($touch === 'first' ? $enquiry->first_touch : $enquiry->last_touch) ?? [];
        $data = array_intersect_key($data, array_flip(Attribution::FIELDS)) + ['form_name' => $enquiry->form_name];

        $values = [];
        foreach (self::TRACKING as $key => $name) {
            $values["{$name}_{$touch}"] = (string) ($data[$key] ?? '');
        }

        return $values;
    }
}
