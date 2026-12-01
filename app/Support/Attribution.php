<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Where a visitor came from. The first visit is remembered for 30 days and never overwritten;
 * the latest visit that carried a campaign tag, click id or outside referrer is kept beside it.
 * If the visitor refuses marketing cookies, both are held only for the current session.
 */
class Attribution
{
    /** Query string values that identify a campaign or an ad click. */
    public const PARAMETERS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid'];

    /** Everything stored for a touch. */
    public const FIELDS = [...self::PARAMETERS, 'referrer', 'landing_page'];

    private const DAYS = 30;

    private const COOKIES = ['first' => 'dts_first', 'last' => 'dts_last'];

    public static function capture(Request $request): void
    {
        $current = self::current($request);
        $touches = self::touches($request);

        $isNewSource = $current['referrer'] !== null || array_intersect_key(array_filter($current), array_flip(self::PARAMETERS)) !== [];
        $first = $touches['first'] ?: $current;
        $last = ($isNewSource || ! $touches['last']) ? $current : $touches['last'];

        if (CookieChoice::refusedMarketing($request)) {
            $request->session()->put('attribution', compact('first', 'last'));
            foreach (self::COOKIES as $cookie) {
                if ($request->hasCookie($cookie)) {
                    Cookie::queue(Cookie::forget($cookie));
                }
            }

            return;
        }

        foreach (compact('first', 'last') as $key => $touch) {
            // Only write when something changed; the lifetime counts from when the touch happened.
            if ($touch !== $touches[$key] || ! $request->hasCookie(self::COOKIES[$key])) {
                $expires = Carbon::parse($touch['at'])->addDays(self::DAYS);
                $minutes = max(1, (int) now()->diffInMinutes($expires));
                Cookie::queue(self::COOKIES[$key], json_encode($touch, JSON_UNESCAPED_SLASHES), $minutes);
            }
        }
    }

    /** @return array{first: array, last: array} empty arrays when nothing is known */
    public static function touches(Request $request): array
    {
        $stored = $request->hasSession() ? $request->session()->get('attribution', []) : [];

        $touches = [];
        foreach (self::COOKIES as $key => $cookie) {
            $touch = json_decode((string) $request->cookie($cookie), true) ?: ($stored[$key] ?? []);
            $fresh = isset($touch['at']) && Carbon::parse($touch['at'])->addDays(self::DAYS)->isFuture();
            $touches[$key] = $fresh ? $touch : [];
        }

        return $touches;
    }

    /** A short label for the inbox: campaign source, ad click, referring site or "direct". */
    public static function source(array $touch): string
    {
        $referrer = parse_url((string) ($touch['referrer'] ?? ''), PHP_URL_HOST);

        return Str::limit(match (true) {
            ! empty($touch['utm_source']) => Str::lower($touch['utm_source']),
            ! empty($touch['gclid']), ! empty($touch['gbraid']), ! empty($touch['wbraid']) => 'google ads',
            ! empty($referrer) => preg_replace('/^www\./', '', $referrer),
            default => 'direct',
        }, 147);
    }

    private static function current(Request $request): array
    {
        $clean = fn ($value, int $limit) => is_string($value) && trim($value) !== ''
            ? mb_substr(trim(strip_tags($value)), 0, $limit)
            : null;

        $touch = [];
        foreach (self::PARAMETERS as $parameter) {
            $touch[$parameter] = $clean($request->query($parameter), 150);
        }

        $referrer = $request->headers->get('referer');
        $external = $referrer && parse_url($referrer, PHP_URL_HOST) !== $request->getHost();

        $touch['referrer'] = $external ? $clean($referrer, 250) : null;
        $touch['landing_page'] = $clean($request->fullUrl(), 300);
        $touch['at'] = now()->toIso8601String();

        return $touch;
    }
}
