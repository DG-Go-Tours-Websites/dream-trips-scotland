<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Models\Enquiry;
use App\Models\QuizStep;
use App\Services\Ghl\GhlClient;
use App\Services\Sheets\SheetsClient;
use App\Support\Attribution;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('admin.enquiries.index', [
            'filters' => $filters,
            'enquiries' => Enquiry::filter($filters)->latest()->latest('id')->paginate(25)->withQueryString(),
            'sources' => Enquiry::distinct()->orderBy('source')->pluck('source'),
            // Every form that has sent an enquiry, with how many match the other filters.
            'forms' => Enquiry::distinct()->orderBy('form_name')->pluck('form_name')->filter()->values(),
            'formCounts' => Enquiry::filter(['form' => null] + $filters)->toBase()->selectRaw('form_name, count(*) as total')->groupBy('form_name')->pluck('total', 'form_name'),
        ]);
    }

    /**
     * The filtered list as a spreadsheet file (UTF-8 with a BOM so Excel reads accents). With a form
     * chosen, the file is named after it and has only the columns that form fills in. Rows are
     * streamed in batches, so a large export never holds everything in memory.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $query = Enquiry::filter($filters);
        $columns = $this->columns(clone $query);
        $name = isset($filters['form']) ? Str::slug($filters['form']).'-form-enquiries' : 'enquiries';

        $response = response()->streamDownload(function () use ($query, $columns) {
            set_time_limit(0);
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_keys($columns), escape: '');
            foreach ($query->with('notes')->lazyById(500) as $enquiry) {
                fputcsv($out, array_map(fn ($value) => $this->safe($value($enquiry)), array_values($columns)), escape: '');
            }
            fclose($out);
        }, $name.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);

        // Lets the button stop showing "Preparing…" once the download has started.
        if (preg_match('/^[A-Za-z0-9]{8,40}$/', (string) $request->query('token'))) {
            $response->headers->setCookie(cookie('export_token', $request->query('token'), 2, httpOnly: false));
        }

        return $response;
    }

    /**
     * Column label => value. Fields no matching enquiry has filled in are left out, and each survey
     * question gets its own column.
     *
     * @return array<string, \Closure(Enquiry): mixed>
     */
    private function columns(Builder $query): array
    {
        $optional = [
            'phone_country' => ['Phone country', fn (Enquiry $e) => $e->phone_country],
            'package_name' => ['Package', fn (Enquiry $e) => $e->package_name],
            'travel_date' => ['Travel date', fn (Enquiry $e) => $e->travel_date?->toDateString()],
            'time_of_year' => ['Time of year', fn (Enquiry $e) => $e->time_of_year],
            'group_size' => ['People', fn (Enquiry $e) => $e->group_size],
            'nights' => ['Nights', fn (Enquiry $e) => $e->nights],
            'second_quote' => ['Second quote', fn (Enquiry $e) => $e->second_quote],
            'special_request' => ['Message / special request', fn (Enquiry $e) => $e->special_request],
        ];
        $filled = (array) (clone $query)->toBase()->selectRaw(implode(', ', array_map(
            fn ($column) => "count(nullif(trim(cast({$column} as char)), '')) as {$column}", array_keys($optional),
        )))->first();

        $columns = [
            'ID' => fn (Enquiry $e) => $e->id,
            'Received (UTC)' => fn (Enquiry $e) => $e->created_at->format('Y-m-d H:i:s'),
            'Status' => fn (Enquiry $e) => Enquiry::STATUSES[$e->status] ?? $e->status,
            'Form' => fn (Enquiry $e) => $e->form_name,
            'First name' => fn (Enquiry $e) => $e->first_name,
            'Last name' => fn (Enquiry $e) => $e->last_name,
            'Email' => fn (Enquiry $e) => $e->email,
            'Phone' => fn (Enquiry $e) => $e->phone,
        ];
        foreach ($optional as $column => [$label, $value]) {
            if ((int) ($filled[$column] ?? 0) > 0) {
                $columns[$label] = $value;
            }
        }

        // One column per survey question, in the survey's order.
        $questions = [];
        foreach ((clone $query)->whereNotNull('quiz_answers')->select(['id', 'quiz_answers'])->lazyById(1000) as $enquiry) {
            foreach ($enquiry->quiz_answers ?? [] as $answer) {
                $questions[$answer['key'] ?? $answer['question']] ??= $answer['question'] ?? $answer['key'];
            }
        }
        $order = QuizStep::orderBy('sort_order')->pluck('key')->flip();
        uksort($questions, fn ($a, $b) => ($order[$a] ?? PHP_INT_MAX) <=> ($order[$b] ?? PHP_INT_MAX));
        foreach ($questions as $key => $question) {
            $columns[$question] = fn (Enquiry $e) => collect($e->quiz_answers ?? [])->first(fn ($a) => ($a['key'] ?? $a['question']) === $key)['answer'] ?? null;
        }

        $columns += [
            'Consent given' => fn (Enquiry $e) => $e->consent ? 'Yes' : 'No',
            'Consent time (UTC)' => fn (Enquiry $e) => $e->consented_at?->format('Y-m-d H:i:s'),
            'Consent version' => fn (Enquiry $e) => $e->consent_version,
            'Consent text' => fn (Enquiry $e) => $e->consent_text,
            'IP address' => fn (Enquiry $e) => $e->ip_address,
            'Browser' => fn (Enquiry $e) => $e->user_agent,
            'Page' => fn (Enquiry $e) => $e->page_url,
            'Source' => fn (Enquiry $e) => $e->source,
        ];
        foreach (['first_touch' => 'First', 'last_touch' => 'Last'] as $column => $label) {
            foreach (Attribution::FIELDS as $field) {
                $columns["{$label} {$field}"] = fn (Enquiry $e) => $e->{$column}[$field] ?? null;
            }
        }

        return $columns + [
            'GoHighLevel' => fn (Enquiry $e) => $e->ghl_status,
            'GoHighLevel contact' => fn (Enquiry $e) => $e->ghl_contact_id,
            'Notes' => fn (Enquiry $e) => $e->notes->map(fn ($note) => $note->body)->implode(' | '),
        ];
    }

    public function show(Enquiry $enquiry, GhlClient $ghl): View
    {
        $enquiry->load('notes.author');

        return view('admin.enquiries.show', ['enquiry' => $enquiry, 'ghlEnabled' => $ghl->enabled(), 'sheetsEnabled' => app(SheetsClient::class)->enabled()]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $enquiry->update($request->validate(['status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))]]));

        return back()->with('status', 'Status saved.');
    }

    public function note(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']], [], ['body' => 'note']);
        $enquiry->notes()->create($data + ['admin_user_id' => $request->user()->id]);

        return back()->with('status', 'Note added.');
    }

    /** Send to GoHighLevel now, so staff see the result immediately. */
    public function sync(Enquiry $enquiry, GhlClient $ghl): RedirectResponse
    {
        if (! $ghl->enabled()) {
            return back()->with('error', 'GoHighLevel is off or paused (GHL Integration tab).');
        }

        $enquiry->forceFill(['ghl_status' => 'pending', 'ghl_error' => null])->save();
        SyncEnquiryToGhl::dispatchSync($enquiry);

        return $enquiry->refresh()->ghl_status === 'synced'
            ? back()->with('status', 'Sent to GoHighLevel.')
            : back()->with('error', 'GoHighLevel did not accept it: '.$enquiry->ghl_error);
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry deleted.');
    }

    private function filters(Request $request): array
    {
        $filters = $request->query();

        return array_filter([
            'q' => is_string($filters['q'] ?? null) ? trim($filters['q']) : null,
            'status' => array_key_exists((string) $request->query('status'), Enquiry::STATUSES) ? $request->query('status') : null,
            'source' => is_string($filters['source'] ?? null) ? $filters['source'] : null,
            'form' => is_string($filters['form'] ?? null) ? $filters['form'] : null,
            'from' => $this->date($filters['from'] ?? null),
            'to' => $this->date($filters['to'] ?? null),
        ]);
    }

    private function date(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : null;
    }

    /** Stop spreadsheet programs running visitor text as a formula. */
    private function safe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
