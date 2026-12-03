<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToSheet;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\Sheets\SheetRow;
use App\Services\Sheets\SheetsClient;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Throwable;

/** The Google Sheets tab: connection, on/off switch, a test row and catching up past enquiries. */
class SheetsController extends Controller
{
    /** Past enquiries sent per press of "Send past enquiries". */
    private const BATCH = 25;

    public function edit(SheetsClient $sheets): View
    {
        return view('admin.sheets', [
            'sheets' => $sheets,
            'hasUrl' => filled(site('sheets_url')),
            'hasSecret' => filled(site('sheets_secret')),
            'counts' => Enquiry::selectRaw('sheet_status, count(*) as total')->groupBy('sheet_status')->pluck('total', 'sheet_status'),
            'behind' => Enquiry::where('sheet_status', '!=', 'synced')->count(),
            'script' => file_get_contents(resource_path('google-sheets/Code.gs')),
            'columns' => SheetRow::header(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sheets_url' => ['nullable', 'string', 'max:300', 'regex:#^https://script\.google\.com/macros/s/[A-Za-z0-9_-]+/exec$#'],
            'sheets_secret' => ['nullable', 'string', 'regex:/^[A-Za-z0-9]{16,100}$/'],
            'forget_url' => ['boolean'],
            'sheets_enabled' => ['boolean'],
        ], [
            'sheets_url.regex' => 'The web app address starts with https://script.google.com/macros/s/ and ends with /exec (Deploy > Manage deployments in Apps Script).',
            'sheets_secret.regex' => 'The secret key is letters and numbers only, at least 16 of them. Press Generate for one.',
        ], ['sheets_url' => 'web app address', 'sheets_secret' => 'secret key']);

        if ($request->boolean('forget_url')) {
            Setting::where('key', 'sheets_url')->delete();
        } elseif (! empty($data['sheets_url'])) {
            Setting::updateOrCreate(['key' => 'sheets_url'], ['value' => Crypt::encryptString($data['sheets_url'])]);
        }
        if (! empty($data['sheets_secret'])) {
            Setting::updateOrCreate(['key' => 'sheets_secret'], ['value' => Crypt::encryptString($data['sheets_secret'])]);
        }
        Setting::updateOrCreate(['key' => 'sheets_enabled'], ['value' => ($data['sheets_enabled'] ?? false) ? '1' : '0']);

        return redirect()->route('admin.sheets.edit')->with('status', 'Google Sheets settings saved.');
    }

    /** A new random secret, saved at once and shown this one time so it can be pasted into the script. */
    public function generate(): RedirectResponse
    {
        $secret = Str::random(32);
        Setting::updateOrCreate(['key' => 'sheets_secret'], ['value' => Crypt::encryptString($secret)]);

        return redirect()->route('admin.sheets.edit')->with('new_secret', $secret)
            ->with('status', 'A new secret key was saved. Paste it into the script (step 4) now: it will not be shown again.');
    }

    /** Adds one line marked TEST on every tab, so staff can see the connection and each tab work. */
    public function test(SheetsClient $sheets): RedirectResponse
    {
        if (! $sheets->configured()) {
            return $this->result(false, 'Save the web app address and a secret key first.');
        }

        $blank = array_fill_keys(SheetRow::header(), '');
        // Each tab finds rows by Enquiry ID, so "TEST" on every tab never clashes, and a second press updates the same lines.
        $rows = array_map(fn (string $tab) => ['Enquiry ID' => 'TEST', 'Received (UTC)' => now()->format('Y-m-d H:i'), 'Form' => "Connection test for {$tab} (safe to delete)", 'First name' => 'TEST'] + $blank + ['_tab' => $tab], SheetRow::TABS);

        try {
            $sheets->send($rows);
        } catch (Throwable $e) {
            return $this->result(false, $e->getMessage());
        }

        return $this->result(true, 'A TEST line was written to each of the '.count(SheetRow::TABS).' tabs ('.implode(', ', SheetRow::TABS).'). Delete them whenever you like; pressing again updates the same lines.');
    }

    /** Sends enquiries that are not in the sheet yet, oldest first, a batch at a time. */
    public function backfill(SheetsClient $sheets): RedirectResponse
    {
        if (! $sheets->enabled()) {
            return $this->result(false, 'Connect the sheet and tick "Send enquiries to Google Sheets" first.');
        }

        $batch = Enquiry::where('sheet_status', '!=', 'synced')->oldest()->oldest('id')->limit(self::BATCH)->get();
        if ($batch->isEmpty()) {
            return $this->result(true, 'Every enquiry is already in the sheet.');
        }

        try {
            $sheets->send($batch->map(fn (Enquiry $enquiry) => SheetRow::for($enquiry))->all());
        } catch (Throwable $e) {
            Enquiry::whereKey($batch->modelKeys())->update(['sheet_status' => 'failed', 'sheet_error' => mb_substr($e->getMessage(), 0, 500)]);

            return $this->result(false, $e->getMessage());
        }

        Enquiry::whereKey($batch->modelKeys())->update(['sheet_status' => 'synced', 'sheet_error' => null, 'sheet_synced_at' => now()]);
        $left = Enquiry::where('sheet_status', '!=', 'synced')->count();

        return $this->result(true, "Sent {$batch->count()} enquiries.".($left ? " {$left} still to send: press again." : ' Every enquiry is now in the sheet.'));
    }

    /** Sends one enquiry now (from its page), so staff see the result at once. */
    public function resend(Enquiry $enquiry, SheetsClient $sheets): RedirectResponse
    {
        if (! $sheets->enabled()) {
            return back()->with('error', 'Google Sheets is off or paused (Google Sheets tab).');
        }

        SyncEnquiryToSheet::dispatchSync($enquiry);

        return $enquiry->refresh()->sheet_status === 'synced'
            ? back()->with('status', 'Sent to the Google Sheet.')
            : back()->with('error', 'The Google Sheet did not accept it: '.$enquiry->sheet_error);
    }

    private function result(bool $passed, string $message): RedirectResponse
    {
        return redirect()->route('admin.sheets.edit')->with('check', [$passed, $message]);
    }
}
