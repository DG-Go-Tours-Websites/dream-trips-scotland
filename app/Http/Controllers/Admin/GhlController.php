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

    /**
     * Checks the token and Location ID one permission at a time, so a missing permission is named
     * instead of failing the whole test. Read-only: creates nothing and sends no contact.
     */
    public function test(GhlClient $ghl): RedirectResponse
    {
        if (! $ghl->configured()) {
            return $this->result(false, 'Save a Location ID and an API token first.');
        }

        $definitions = array_keys(GhlFields::definitions());
        $checks = [];
        $missing = null;

        // Custom fields: needed for every enquiry (locations/customFields.readonly).
        try {
            $missing = array_diff($definitions, array_keys($ghl->fieldIds(fresh: true)));
            $checks[] = [true, 'Custom fields can be read: '.(count($definitions) - count($missing)).' of '.count($definitions).' exist'.($missing ? ' (press "Create missing custom fields")' : '').'.'];
        } catch (Throwable $e) {
            $checks[] = [false, 'Custom fields: '.$this->explain($e, 'locations/customFields.readonly')];
        }

        // Contacts: the duplicate check every enquiry runs (contacts.readonly). The address is fictional; nothing is saved.
        try {
            $ghl->findByEmail('connection-test@example.com');
            $checks[] = [true, 'Contacts can be searched.'];
        } catch (Throwable $e) {
            $checks[] = [false, 'Contacts: '.$this->explain($e, 'contacts.readonly')];
        }

        // Sub-account name: only for this message (locations.readonly), so a failure here does not stop enquiries.
        try {
            $name = $ghl->location()['name'] ?? null;
            $checks[] = [true, 'Sub-account: '.($name ?: $ghl->locationId()).'.'];
        } catch (Throwable $e) {
            $checks[] = [null, 'Sub-account name could not be read (optional): '.$this->explain($e, 'locations.readonly')];
        }

        $passed = $checks[0][0] === true && $checks[1][0] === true;

        return redirect()->route('admin.ghl.edit')->with('check', [
            $passed,
            $passed ? 'Connected. Enquiries can be sent to GoHighLevel.' : 'GoHighLevel did not accept everything enquiries need. Details below.',
            $checks,
        ]);
    }

    /**
     * Adds the custom fields enquiries use. Safe to repeat: existing fields are found by name or key
     * and left alone, and one refused field does not stop the others.
     */
    public function setup(GhlClient $ghl): RedirectResponse
    {
        if (! $ghl->configured()) {
            return $this->result(false, 'Save a Location ID and an API token first.');
        }

        try {
            $existing = $ghl->fieldIds(fresh: true);
        } catch (Throwable $e) {
            return $this->result(false, $this->explain($e, 'locations/customFields.readonly'));
        }

        $created = 0;
        $problems = [];
        foreach (GhlFields::definitions() as $name => $type) {
            if (isset($existing[$name])) {
                continue;
            }
            try {
                $ghl->createCustomField($name, $type);
                $created++;
            } catch (Throwable $e) {
                $problems[] = [false, "{$name}: ".$this->explain($e, 'locations/customFields.write')];
            }
        }

        // Fields that clashed may exist under another name; look again so enquiries can use them.
        $found = $ghl->fieldIds(fresh: true);
        $stillMissing = array_diff(array_keys(GhlFields::definitions()), array_keys($found));
        $total = count(GhlFields::definitions());

        $summary = ($created ? "Created {$created} custom field(s). " : 'Nothing new was created. ')
            .(count($found)." of {$total} fields are ready".($stillMissing ? '; missing: '.implode(', ', $stillMissing) : '').'.');

        return redirect()->route('admin.ghl.edit')->with('check', [! $stillMissing, $summary, $problems]);
    }

    private function result(bool $passed, string $message): RedirectResponse
    {
        return redirect()->route('admin.ghl.edit')->with('check', [$passed, $message]);
    }

    /**
     * A plain-English reason, with GoHighLevel's own words. Responses never contain the token.
     * GoHighLevel answers 401 both for a wrong token and for a token without the needed permission.
     */
    private function explain(Throwable $e, ?string $scope = null): string
    {
        if ($e instanceof RequestException) {
            $status = $e->response->status();
            $said = $e->response->json('message');
            $said = is_array($said) ? implode(' ', $said) : (string) $said;
            $said = $said !== '' ? ' GoHighLevel said: "'.Str::limit(strip_tags($said), 160).'"' : '';

            $hint = match (true) {
                $status === 401 && str_contains(strtolower($said), 'scope') => "The token is missing the {$scope} permission: edit the Private Integration in GoHighLevel and tick it, then test again.",
                $status === 401 && str_contains(strtolower($said), 'jwt') => 'This is not a Private Integration token (it may be an old API key). Create one under the sub-account\'s Settings > Private Integrations.',
                $status === 401 => 'Rejected (401): either the token is wrong, it belongs to a different sub-account or the agency, or it lacks the '.$scope.' permission.',
                $status === 403 => "Not allowed (403): the token needs the {$scope} permission, and must belong to the sub-account with this Location ID.",
                str_contains(strtolower($said), 'already exists') => "A custom field with this name or key already exists in GoHighLevel ({$status}).",
                $status === 404 || str_contains(strtolower($said), 'location') => "GoHighLevel did not accept the Location ID ({$status}). Copy it again from Settings > Business Profile.",
                in_array($status, [400, 422], true) => "GoHighLevel refused the request ({$status}).",
                default => "GoHighLevel answered with an error ({$status}).",
            };

            return $hint.$said;
        }

        report($e);

        return 'GoHighLevel could not be reached. Try again in a minute.';
    }
}
