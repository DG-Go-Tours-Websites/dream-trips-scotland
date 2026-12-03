<?php

namespace App\Http\Controllers\Admin;

use App\Admin\DashboardStats;
use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Setting;
use App\Services\Ghl\GhlClient;
use App\Services\Recaptcha;
use App\Services\Sheets\SheetsClient;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, Recaptcha $recaptcha, GhlClient $ghl): View
    {
        $stats = new DashboardStats($request->integer('days', 30));

        return view('admin.dashboard', [
            'stats' => $stats,
            'recent' => Enquiry::latest()->latest('id')->limit(10)->get(),
            'health' => $this->health($recaptcha, $ghl),
        ]);
    }

    /**
     * The site health checklist: [ok, title, what to do, where to fix it].
     *
     * @return array<int, array{bool, string, string, string}>
     */
    private function health(Recaptcha $recaptcha, GhlClient $ghl): array
    {
        $failed = Enquiry::where('ghl_status', 'failed')->count();
        $placeholders = Media::where('is_placeholder', true)->count();
        $confirm = Setting::where('value', 'like', '%[CONFIRM%')->count();
        $recaptchaFix = route('admin.recaptcha.edit');
        $ghlFix = route('admin.ghl.edit');
        $settingsFix = route('admin.settings.edit');

        $recaptchaProblem = match (true) {
            ! $recaptcha->enabled() => 'reCAPTCHA is switched off, so forms accept robots. Switch it on before launch.',
            $recaptcha->usesTestKeys() => 'reCAPTCHA is using Google\'s test keys, which let every robot through. Add your own keys.',
            ! $recaptcha->siteKey() => 'reCAPTCHA keys are missing, so enquiry forms are switched off.',
            default => null,
        };

        return [
            [! $recaptchaProblem, 'Real reCAPTCHA keys', (string) $recaptchaProblem, $recaptchaFix],
            [$ghl->enabled(), 'GoHighLevel connected', $ghl->configured()
                ? 'GoHighLevel is paused: enquiries are not being sent to your CRM.'
                : 'GoHighLevel is off: enquiries are not being sent to your CRM (no token and location id are set).', $ghlFix],
            [app(SheetsClient::class)->enabled(), 'Google Sheet log connected', 'Enquiries are not being added to a Google Sheet.', route('admin.sheets.edit')],
            [! $failed, 'Enquiries reach GoHighLevel', "{$failed} enquiry(ies) did not reach GoHighLevel. Open them to retry.", route('admin.enquiries.index')],
            [filled(site('phone')) && ! str_contains((string) site('phone'), '[CONFIRM'), 'Phone number set', 'The phone number is missing or still a placeholder.', $settingsFix],
            [filled(site('gtm_id')), 'Google Tag Manager ID set', 'Visits and conversion events (enquiry_submit, enquiry_thank_you) are not being measured.', $settingsFix],
            [filled(site('notification_emails')), 'Notification email set', 'Nobody is emailed when an enquiry arrives.', $settingsFix],
            [! in_array(config('mail.default'), ['log', 'array'], true), 'Email is being sent', 'This server only writes messages to its log. Set up a mail service in .env.', $settingsFix],
            [! $placeholders, 'All images in place', "{$placeholders} images are still placeholders.", route('admin.media.index')],
            [! $confirm, 'No [CONFIRM] placeholders in settings', "{$confirm} setting(s) still hold a placeholder.", $settingsFix],
        ];
    }
}
