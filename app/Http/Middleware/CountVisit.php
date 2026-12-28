<?php

namespace App\Http\Middleware;

use App\Support\Analytics\VisitorCounter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Counts a public page view for the admin Analytics tab once the page has been sent, so it never slows a page down or breaks it. */
class CountVisit
{
    public function __construct(private VisitorCounter $counter) {}

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            if ($this->counter->shouldCount($request, $response)) {
                $this->counter->record($request);
            }
        } catch (\Throwable $e) {
            report($e); // counting is never allowed to affect the site
        }
    }
}
