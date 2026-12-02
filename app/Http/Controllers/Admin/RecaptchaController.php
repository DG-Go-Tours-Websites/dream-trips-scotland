<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\Recaptcha;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

/** The reCAPTCHA tab: keys, the on/off switch and a check of the secret key. */
class RecaptchaController extends Controller
{
    public function edit(Recaptcha $recaptcha): View
    {
        return view('admin.recaptcha', [
            'recaptcha' => $recaptcha,
            'siteKey' => Setting::where('key', 'recaptcha_site_key')->value('value'),
            'hasSecret' => Setting::where('key', 'recaptcha_secret_key')->whereNotNull('value')->exists(),
            'mask' => $recaptcha->savedSecretMask(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recaptcha_site_key' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{20,100}$/'],
            'recaptcha_secret' => ['nullable', 'string', 'regex:/^[A-Za-z0-9_-]{20,100}$/'],
            'forget_secret' => ['boolean'],
            'recaptcha_enabled' => ['boolean'],
        ], [
            'recaptcha_site_key.regex' => 'The site key should be letters, numbers, dashes and underscores only (copy it again from Google).',
            'recaptcha_secret.regex' => 'The secret key should be letters, numbers, dashes and underscores only (copy it again from Google).',
        ], ['recaptcha_site_key' => 'site key', 'recaptcha_secret' => 'secret key']);

        $siteKey = $data['recaptcha_site_key'] ?? null;
        $secret = $data['recaptcha_secret'] ?? null;
        $forget = (bool) ($data['forget_secret'] ?? false);
        $hasSecret = ! $forget && ($secret || Setting::where('key', 'recaptcha_secret_key')->whereNotNull('value')->exists());

        // The two keys only work as a pair. Both empty means "use the keys in the server .env file".
        if (($siteKey || $hasSecret) && (! $siteKey || ! $hasSecret)) {
            return back()->withInput($request->except('recaptcha_secret'))
                ->withErrors(['recaptcha_secret' => 'Enter both the site key and the secret key, or clear both to use the keys in the server .env file.']);
        }

        Setting::updateOrCreate(['key' => 'recaptcha_site_key'], ['value' => $siteKey]);
        Setting::updateOrCreate(['key' => 'recaptcha_enabled'], ['value' => ($data['recaptcha_enabled'] ?? false) ? '1' : '0']);

        if ($forget) {
            Setting::where('key', 'recaptcha_secret_key')->delete();
        } elseif ($secret) {
            Setting::updateOrCreate(['key' => 'recaptcha_secret_key'], ['value' => Crypt::encryptString($secret)]);
        }

        return redirect()->route('admin.recaptcha.edit')->with('status', 'reCAPTCHA settings saved.');
    }

    /** Asks Google whether the secret key in use is recognised. No visitor token is needed for that. */
    public function check(Recaptcha $recaptcha): RedirectResponse
    {
        return redirect()->route('admin.recaptcha.edit')->with('check', $recaptcha->checkSecret());
    }
}
