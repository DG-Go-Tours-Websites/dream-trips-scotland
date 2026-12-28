<?php

namespace App\Http\Controllers\Admin;

use App\Admin\TrafficReport;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Analytics\VisitorCounter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Visitor analytics: monthly visits and unique visitors (see App\Support\Analytics\VisitorCounter). */
class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.analytics.index', [
            'report' => new TrafficReport((int) $request->query('months', 12)),
            'tracking' => VisitorCounter::enabled(),
        ]);
    }

    /** Admins can pause counting (nothing is deleted). */
    public function tracking(Request $request): RedirectResponse
    {
        $on = $request->boolean('analytics_enabled');
        Setting::updateOrCreate(['key' => 'analytics_enabled'], ['value' => $on ? '1' : '0']);

        return back()->with('status', $on ? 'Visitor counting is on.' : 'Visitor counting is paused. Nothing is deleted, and months already counted stay as they are.');
    }
}
