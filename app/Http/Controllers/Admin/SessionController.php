<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnforceIdleTimeout;
use App\Support\Security\SecuritySettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Answers the inactivity timer in the browser. Both routes sit behind EnforceIdleTimeout, which has already
 * signed the person out (and answered 401) if the time was up, so reaching here means there is time left.
 */
class SessionController extends Controller
{
    public function __construct(private SecuritySettings $settings) {}

    /** "I am still here": the middleware has just recorded the activity. */
    public function keepAlive(Request $request): JsonResponse
    {
        return $this->remaining($request);
    }

    /** How long is left, without counting as activity. */
    public function status(Request $request): JsonResponse
    {
        return $this->remaining($request);
    }

    private function remaining(Request $request): JsonResponse
    {
        $left = $this->settings->idleSeconds() - (now()->timestamp - (int) $request->session()->get(EnforceIdleTimeout::KEY, now()->timestamp));

        return response()->json(['remaining' => max(0, $left)]);
    }
}
