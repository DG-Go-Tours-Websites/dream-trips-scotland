<?php

namespace App\Http\Middleware;

use App\Support\Attribution;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Records where a visitor came from on each public page view. See App\Support\Attribution. */
class CaptureAttribution
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && ! $request->is('admin', 'admin/*', 'sitemap.xml', 'robots.txt') && $response->getStatusCode() === 200) {
            Attribution::capture($request);
        }

        return $response;
    }
}
