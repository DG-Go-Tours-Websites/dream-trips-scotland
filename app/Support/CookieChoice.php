<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * The visitor's cookie banner choice. The banner (resources/js/components/cookie-banner.js)
 * writes the "dts_consent" cookie as "a0m0": analytics and marketing, each 0 or 1.
 */
class CookieChoice
{
    public const COOKIE = 'dts_consent';

    /** True only when the visitor has explicitly refused marketing cookies. */
    public static function refusedMarketing(Request $request): bool
    {
        $value = $request->cookie(self::COOKIE);

        return is_string($value) && preg_match('/^a[01]m0$/', $value) === 1;
    }
}
