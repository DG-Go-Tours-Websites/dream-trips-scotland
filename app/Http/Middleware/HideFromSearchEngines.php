<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds a "noindex" header to the admin always, and to every response when
 * SITE_NOINDEX is on (preview servers). Admin pages are also never cached.
 */
class HideFromSearchEngines
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $admin = $request->is('admin', 'admin/*');

        if ($admin || config('site.noindex')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if ($admin) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
