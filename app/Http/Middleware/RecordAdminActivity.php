<?php

namespace App\Http\Middleware;

use App\Support\Audit\ActivityRecorder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Turns on History recording for a signed-in admin request. Entries are written in one insert
 * after the response has been sent, and only when the request did not fail.
 */
class RecordAdminActivity
{
    public function __construct(private ActivityRecorder $recorder) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethodSafe()) {
            $this->recorder->start($request->user(), $request->route()?->getName(), $request->route()?->getActionMethod());
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $response->getStatusCode() < 500 ? $this->recorder->flush() : $this->recorder->discard();
    }
}
