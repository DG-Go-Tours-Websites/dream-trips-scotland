<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Media;
use App\Services\Ghl\GhlClient;
use App\Services\Recaptcha;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(Recaptcha $recaptcha, GhlClient $ghl): View
    {
        $failed = Enquiry::where('ghl_status', 'failed')->count();
        $missing = Media::where('is_placeholder', true)->count();

        // Things staff should act on, shown only while they apply.
        $warnings = array_values(array_filter([
            $recaptcha->usesTestKeys() ? 'reCAPTCHA is using Google\'s test keys, which let every robot through. Add real keys in Site settings before launch.' : null,
            ! $recaptcha->siteKey() ? 'reCAPTCHA keys are missing, so enquiry forms are switched off.' : null,
            ! site('notification_emails') ? 'No notification email addresses are set, so nobody is told about new enquiries.' : null,
            in_array(config('mail.default'), ['log', 'array'], true) ? 'Email is not being sent: this server only writes messages to its log. Set up a mail service in .env.' : null,
            ! $ghl->enabled() ? 'GoHighLevel is off: no token and location id are set.' : null,
            $failed ? "{$failed} enquiry(ies) did not reach GoHighLevel. Open them to retry." : null,
            ! site('gtm_id') ? 'No Google Tag Manager container is set, so visits and conversions are not being measured.' : null,
            $missing ? "{$missing} images are still placeholders (see Images)." : null,
        ]));

        return view('admin.dashboard', [
            'week' => Enquiry::where('created_at', '>=', now()->startOfWeek())->count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'total' => Enquiry::count(),
            'recent' => Enquiry::latest()->latest('id')->limit(10)->get(),
            'warnings' => $warnings,
        ]);
    }
}
