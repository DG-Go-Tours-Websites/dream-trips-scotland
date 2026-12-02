<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Throwable;

/** The GoHighLevel tab: connection details, the on/off switch, a connection test and field setup. */
class GhlController extends Controller
{
    public function edit(GhlClient $ghl): View
    {
        return view('admin.ghl', [
            'ghl' => $ghl,
            'locationId' => Setting::where('key', 'ghl_location_id')->value('value'),
            'hasToken' => Setting::where('key', 'ghl_api_token')->whereNotNull('value')->exists(),
            'mask' => $ghl->savedTokenMask(),
            'fieldCount' => count(GhlFields::definitions()),
            'counts' => Enquiry::selectRaw('ghl_status, count(*) as total')->groupBy('ghl_status')->pluck('total', 'ghl_status'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ghl_location_id' => ['nullable', 'string', 'regex:/^[A-Za-z0-9]{10,40}$/'],
            'ghl_api_token' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_.\-]{20,400}$/'],
            'forget_token' => ['boolean'],
            'ghl_enabled' => ['boolean'],
        ], [
            'ghl_location_id.regex' => 'A Location ID is letters and numbers only (copy it again from GoHighLevel).',
            'ghl_api_token.regex' => 'The token should be letters, numbers, dashes and dots only, with no spaces (copy it again from GoHighLevel).',
        ], ['ghl_location_id' => 'Location ID', 'ghl_api_token' => 'API token']);

        $location = $data['ghl_location_id'] ?? null;
        $token = $data['ghl_api_token'] ?? null;
        $forget = (bool) ($data['forget_token'] ?? false);
        $hasToken = ! $forget && ($token || Setting::where('key', 'ghl_api_token')->whereNotNull('value')->exists());

        // Both saved values go together. Both empty means "use the values in the server .env file".
        if (($location || $hasToken) && (! $location || ! $hasToken)) {
            return back()->withInput($request->except('ghl_api_token'))
                ->withErrors(['ghl_api_token' => 'Enter both the Location ID and the API token, or clear both to use the values in the server .env file.']);
        }

        Setting::updateOrCreate(['key' => 'ghl_location_id'], ['value' => $location]);
        Setting::updateOrCreate(['key' => 'ghl_enabled'], ['value' => ($data['ghl_enabled'] ?? false) ? '1' : '0']);

        if ($forget) {
            Setting::where('key', 'ghl_api_token')->delete();
        } elseif ($token) {
            Setting::updateOrCreate(['key' => 'ghl_api_token'], ['value' => Crypt::encryptString($token)]);
        }

        return redirect()->route('admin.ghl.edit')->with('status', 'GoHighLevel settings saved.');
    }

    /** Checks the token, the Location ID and the custom fields. Creates nothing and sends no contact. */
    public function test(GhlClient $ghl): RedirectResponse
    {
        if (! $ghl->configured()) {
            return $this->result(false, 'Save a Location ID and an API token first.');
        }

        try {
            $name = $ghl->location()['name'] ?? $ghl->locationId();
            $missing = array_diff(array_keys(GhlFields::definitions()), array_keys($ghl->fieldIds(fresh: true)));
        } catch (Throwable $e) {
            return $this->result(false, $this->explain($e));
        }

        return $missing
            ? $this->result(true, "Connected to {$name}. ".count($missing).' of '.count(GhlFields::definitions()).' custom fields are missing: press "Create missing custom fields".')
            : $this->result(true, "Connected to {$name}. All ".count(GhlFields::definitions()).' custom fields exist.');
    }

    /** Adds the custom fields enquiries use. Safe to repeat. */
    public function setup(GhlClient $ghl): RedirectResponse
    {
        if (! $ghl->configured()) {
            return $this->result(false, 'Save a Location ID and an API token first.');
        }

        try {
            $existing = $ghl->fieldIds(fresh: true);
            $created = 0;
            foreach (GhlFields::definitions() as $name => $type) {
                if (! isset($existing[$name])) {
                    $ghl->createCustomField($name, $type);
                    $created++;
                }
            }
            $ghl->fieldIds(fresh: true);
        } catch (Throwable $e) {
            return $this->result(false, $this->explain($e));
        }

        return $this->result(true, $created ? "Created {$created} custom field(s) in GoHighLevel." : 'Nothing to create: all custom fields already exist.');
    }

    private function result(bool $passed, string $message): RedirectResponse
    {
        return redirect()->route('admin.ghl.edit')->with('check', [$passed, $message]);
    }

    /** A plain-English reason. Messages from the HTTP client contain the response, never the token. */
    private function explain(Throwable $e): string
    {
        if ($e instanceof RequestException) {
            return match ($e->response->status()) {
                401 => 'GoHighLevel rejected the token (401). Check it was copied in full and belongs to the sub-account with this Location ID.',
                403 => 'The token is valid but is not allowed to do that (403). Check the token\'s permissions: see "Which permissions does the token need?".',
                404, 422 => 'GoHighLevel does not recognise this Location ID ('.$e->response->status().'). Copy it again from Settings > Business Profile.',
                default => 'GoHighLevel answered with an error ('.$e->response->status().'): '.Str::limit(strip_tags((string) $e->response->body()), 160),
            };
        }

        report($e);

        return 'GoHighLevel could not be reached, so nothing could be checked. Try again in a minute.';
    }
}
