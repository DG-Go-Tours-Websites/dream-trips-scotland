<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const MEDIA = ['logo_media_id', 'footer_logo_media_id', 'favicon_media_id', 'default_social_media_id'];

    private const SOCIAL = ['facebook_url', 'instagram_url', 'pinterest_url', 'youtube_url'];

    public function edit(): View
    {
        return view('admin.settings', [
            'settings' => Setting::pluck('value', 'key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $emails = function (string $attribute, mixed $value, Closure $fail) {
            foreach (preg_split('/[\s,;]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY) as $address) {
                if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
                    $fail("\"{$address}\" is not an email address.");
                }
            }
        };

        $rules = [
            'brand_name' => ['required', 'string', 'max:100'],
            'legal_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:190'],
            'address' => ['nullable', 'string', 'max:300'],
            'notification_emails' => ['nullable', 'string', 'max:500', $emails],
            'footer_text' => ['nullable', 'string', 'max:300'],
            'default_seo_title' => ['required', 'string', 'max:255'],
            'default_meta_description' => ['required', 'string', 'max:500'],
            'gtm_id' => ['nullable', 'regex:/^GTM-[A-Z0-9]{4,12}$/'],
        ];
        foreach (self::SOCIAL as $key) {
            $rules[$key] = ['nullable', 'url:https,http', 'max:255'];
        }
        foreach (self::MEDIA as $key) {
            $rules[$key] = ['nullable', 'integer', 'exists:media,id'];
        }

        $data = $request->validate($rules, ['gtm_id.regex' => 'A Tag Manager ID looks like GTM-XXXXXXX.'], ['gtm_id' => 'Tag Manager ID']);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Settings saved.');
    }
}
