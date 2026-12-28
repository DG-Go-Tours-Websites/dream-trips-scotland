<?php

namespace App\Support\Analytics;

use App\Support\Security\LoginAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Counts public page views for the admin Analytics tab, without cookies and without keeping anyone's address.
 *
 * - A visitor is a fingerprint of address + browser, hashed with the app key and the month (so it differs every month):
 *   unique visitors are the fingerprints seen in a month.
 * - A visit starts with a visitor's first page view, or the first one after VISIT_MINUTES of nothing.
 * - Robots, signed-in staff, prefetches, non-page requests and the staff area are not counted.
 * Written with the query builder on purpose: this is not an admin change and must not appear in History.
 */
class VisitorCounter
{
    /** Minutes without a page view after which the next one starts a new visit. */
    public const VISIT_MINUTES = 30;

    private const ROBOTS = '/bot|crawl|spider|slurp|archiv|monitor|fetch|scan|lighthouse|headless|phantom|puppeteer|playwright|selenium|python|curl|wget|java\/|go-http|httpclient|okhttp|libwww|preview|facebookexternalhit|pingdom|uptime|validator|checker|gtmetrix|pagespeed/i';

    public static function enabled(): bool
    {
        return site('analytics_enabled') !== '0';
    }

    public function shouldCount(Request $request, Response $response): bool
    {
        if (! self::enabled() || ! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }
        if ($request->is('admin', 'admin/*', 'up') || $this->isStaffSignInPage($request)) {
            return false;
        }
        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html') || $request->ajax()) {
            return false;
        }
        // Browsers say what a request is for: only real page loads count (not frames, images or prefetches).
        $dest = $request->headers->get('Sec-Fetch-Dest');
        if (($dest !== null && $dest !== 'document') || preg_match('/prefetch|prerender/i', $request->headers->get('Sec-Purpose', '').$request->headers->get('Purpose', '').$request->headers->get('X-Moz', ''))) {
            return false;
        }
        $agent = trim((string) $request->userAgent());
        if ($agent === '' || preg_match(self::ROBOTS, $agent)) {
            return false;
        }

        return ! Auth::check(); // staff looking at the site are not visitors
    }

    public function record(Request $request): void
    {
        $now = now();
        $month = $now->format('Y-m');
        $visitor = hash_hmac('sha256', $request->ip().'|'.$request->userAgent(), config('app.key').'|'.$month);

        $isNewVisitor = DB::table('analytics_visitors')->insertOrIgnore(['month' => $month, 'visitor' => $visitor, 'last_seen' => $now]) === 1;
        $isNewVisit = $isNewVisitor;
        if (! $isNewVisitor) {
            $lastSeen = DB::table('analytics_visitors')->where('month', $month)->where('visitor', $visitor)->value('last_seen');
            $isNewVisit = ! $lastSeen || $now->copy()->subMinutes(self::VISIT_MINUTES)->gt($lastSeen);
            DB::table('analytics_visitors')->where('month', $month)->where('visitor', $visitor)->update(['last_seen' => $now]);
        }

        DB::table('analytics_months')->insertOrIgnore(['month' => $month, 'visits' => 0, 'page_views' => 0, 'visitors' => 0]);
        DB::table('analytics_months')->where('month', $month)->update([
            'visits' => DB::raw('visits + '.(int) $isNewVisit),
            'page_views' => DB::raw('page_views + 1'),
            'visitors' => DB::raw('visitors + '.(int) $isNewVisitor),
        ]);

        // Fingerprints are only needed while their month runs (and the next, for a visit that crosses midnight): tidy now and then.
        if ($isNewVisitor && random_int(1, 200) === 1) {
            DB::table('analytics_visitors')->where('month', '<', $now->copy()->startOfMonth()->subMonthNoOverflow()->format('Y-m'))->delete();
        }
    }

    /** The staff sign-in page may be at a secret address; it is not a visit. */
    private function isStaffSignInPage(Request $request): bool
    {
        $path = LoginAddress::path();

        return $path !== null && trim($request->path(), '/') === trim($path, '/');
    }
}
