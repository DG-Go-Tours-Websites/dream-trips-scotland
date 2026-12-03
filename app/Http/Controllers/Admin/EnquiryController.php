<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Models\Enquiry;
use App\Services\Ghl\GhlClient;
use App\Services\Sheets\SheetsClient;
use App\Support\Attribution;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        ]);
    }

    /** The filtered list as a spreadsheet file. */
    public function export(Request $request): StreamedResponse
    {
        $query = Enquiry::filter($this->filters($request))->with('notes')->orderBy('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // lets Excel read accented characters

            $header = null;
            foreach ($query->lazy(200) as $enquiry) {
                $row = $this->row($enquiry);
                if (! $header) {
                    fputcsv($out, $header = array_keys($row), escape: '');
                }
                fputcsv($out, array_map($this->safe(...), array_values($row)), escape: '');
            }
            if (! $header) {
                fputcsv($out, ['No enquiries match'], escape: '');
            }
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
            'from' => $this->date($filters['from'] ?? null),
            'to' => $this->date($filters['to'] ?? null),
        ]);
    }

    private function date(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : null;
    }

    private function row(Enquiry $enquiry): array
    {
        $row = [
            'ID' => $enquiry->id,
            'Received (UTC)' => $enquiry->created_at->format('Y-m-d H:i:s'),
            'Status' => Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status,
            'Form' => $enquiry->form_name,
            'First name' => $enquiry->first_name,
            'Last name' => $enquiry->last_name,
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Package' => $enquiry->package_name,
            'Travel date' => $enquiry->travel_date?->toDateString(),
            'Time of year' => $enquiry->time_of_year,
            'People' => $enquiry->group_size,
            'Nights' => $enquiry->nights,
            'Second quote' => $enquiry->second_quote,
            'Special request' => $enquiry->special_request,
            'Survey answers' => implode(' | ', array_map(fn ($a) => "{$a['question']} {$a['answer']}", $enquiry->quiz_answers ?? [])),
            'Consent given' => $enquiry->consent ? 'Yes' : 'No',
            'Consent time (UTC)' => $enquiry->consented_at?->format('Y-m-d H:i:s'),
            'Consent version' => $enquiry->consent_version,
            'Consent text' => $enquiry->consent_text,
            'IP address' => $enquiry->ip_address,
            'Browser' => $enquiry->user_agent,
            'Page' => $enquiry->page_url,
            'Source' => $enquiry->source,
        ];

        foreach (['first_touch' => 'First', 'last_touch' => 'Last'] as $column => $label) {
            foreach (Attribution::FIELDS as $field) {
                $row["{$label} {$field}"] = $enquiry->{$column}[$field] ?? null;
            }
        }

        return $row + [
            'GoHighLevel' => $enquiry->ghl_status,
            'GoHighLevel contact' => $enquiry->ghl_contact_id,
            'Notes' => $enquiry->notes->map(fn ($note) => $note->body)->implode(' | '),
        ];
    }

    /** Stop spreadsheet programs running visitor text as a formula. */
    private function safe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
