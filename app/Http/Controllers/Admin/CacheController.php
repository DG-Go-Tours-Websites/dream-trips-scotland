<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;

/**
 * "Clear cache" (Admins only): empties the site's own stored copies, so the next visit builds them fresh.
 * It clears the compiled page templates and the application cache (a short list of lookups such as the
 * GoHighLevel field list and sign-in threat scores, which refill themselves). It does not touch the
 * cached settings or routes (a deploy rebuilds those), the database or any upload, and it cannot clear
 * the hosting company's own cache or a visitor's browser.
 */
class CacheController extends Controller
{
    public function clear(): RedirectResponse
    {
        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        // PHP keeps compiled copies of its own files; ask it to drop them where it is allowed to.
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }

        return back()->with('status', 'Cache cleared. Visitors see the latest version on their next visit. If a change still looks old, the hosting cache (hPanel) or the browser may be holding it.');
    }
}
