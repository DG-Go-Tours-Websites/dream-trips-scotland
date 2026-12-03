<?php

namespace App\Services;

use App\Http\Requests\StoreEnquiryRequest;
use App\Jobs\SendEnquiryNotification;
use App\Jobs\SyncEnquiryToGhl;
use App\Jobs\SyncEnquiryToSheet;
use App\Models\Enquiry;
use App\Models\Package;
use App\Models\QuizStep;
use App\Services\Ghl\GhlClient;
use App\Services\Sheets\SheetsClient;
use App\Support\Attribution;
use App\Support\Consent;
use Throwable;

/** Saves an enquiry with its evidence, then tells staff, the CRM and the Google Sheet without holding up the visitor. */
class EnquiryService
{
    public function __construct(private GhlClient $ghl, private SheetsClient $sheets) {}

    public function create(StoreEnquiryRequest $request): Enquiry
    {
        $data = $request->validated();
        $package = empty($data['package_id']) ? null : Package::published()->find($data['package_id']);
        $touches = Attribution::touches($request);

        $enquiry = Enquiry::create([
            'form_name' => $data['form_name'],
            'source' => Attribution::source($touches['last'] ?: $touches['first']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => mb_strtolower($data['email']),
            'phone' => $request->e164(),
            'phone_country' => $data['country_code'],
            'travel_date' => $data['travel_date'] ?? null,
            'time_of_year' => $data['time_of_year'] ?? null,
            'group_size' => $data['group_size'] ?? null,
            'nights' => $data['nights'] ?? null,
            'second_quote' => $data['second_quote'] ?? null,
            'special_request' => $data['special_request'] ?? null,
            'package_id' => $package?->id,
            'package_name' => $package?->title,
            'quiz_answers' => $this->answers($data['quiz'] ?? []),
            'consent' => true,
            'consent_text' => Consent::text(),
            'consent_version' => Consent::VERSION,
            'consented_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
            'page_url' => $this->pageUrl($request),
            'first_touch' => $touches['first'] ?: null,
            'last_touch' => $touches['last'] ?: null,
            'ghl_status' => $this->ghl->enabled() ? 'pending' : 'off',
            'sheet_status' => $this->sheets->enabled() ? 'pending' : 'off',
        ]);

        $this->background(new SendEnquiryNotification($enquiry));
        if ($this->ghl->enabled()) {
            $this->background(new SyncEnquiryToGhl($enquiry));
        }
        if ($this->sheets->enabled()) {
            $this->background(new SyncEnquiryToSheet($enquiry));
        }

        return $enquiry;
    }

    /** With no queue worker ("sync") the job runs after the page has been sent. */
    public function background(object $job): void
    {
        try {
            config('queue.default') === 'sync' ? dispatch($job)->afterResponse() : dispatch($job);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * Only answers that match a live question and option are kept, with the wording shown.
     *
     * @return array<int, array{key: string, question: string, answer: string}>|null
     */
    private function answers(array $posted): ?array
    {
        $answers = QuizStep::forDisplay()->get()->map(function (QuizStep $step) use ($posted) {
            $option = $step->options->firstWhere('value', $posted[$step->key] ?? null);

            return $option ? ['key' => $step->key, 'question' => $step->question, 'answer' => $option->label] : null;
        })->filter()->values()->all();

        return $answers ?: null;
    }

    private function pageUrl(StoreEnquiryRequest $request): ?string
    {
        foreach ([$request->input('page_url'), $request->headers->get('referer')] as $url) {
            if ($url && parse_url($url, PHP_URL_HOST) === $request->getHost()) {
                return mb_substr($url, 0, 500);
            }
        }

        return null;
    }
}
