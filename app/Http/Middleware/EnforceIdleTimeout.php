<?php

namespace App\Http\Middleware;

use App\Models\AdminDraft;
use App\Support\Security\LoginAddress;
use App\Support\Security\SecuritySettings;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Signs an admin out after a period without activity (Security tab, 30 minutes unless changed).
 * This is the real check: the timer and warning in the browser (resources/js/admin/idle-timeout.js)
 * only help, and the browser asks this server whether the time is up.
 *
 * "Activity" is any admin request, plus the keep-alive the page sends while someone is working
 * (so a long form being typed into never times out). The status check and saving or dropping a draft do not count as activity.
 */
class EnforceIdleTimeout
{
    public const KEY = 'admin.last_activity';

    public function __construct(private SecuritySettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs('admin.logout')) {
            return $next($request);
        }

        $session = $request->session();
        $last = $session->get(self::KEY);
        $now = now()->timestamp;

        // A sign-in restored from the "keep me signed in" cookie after the session ended has had no activity to count: sign in again.
        if ($last === null && Auth::viaRemember()) {
            return $this->end($request);
        }

        if ($last !== null && $now - (int) $last >= $this->settings->idleSeconds()) {
            return $this->end($request);
        }

        if (! $request->routeIs('admin.session.status', 'admin.session.draft.*')) {
            $session->put(self::KEY, $now);
        }

        return $next($request);
    }

    private function end(Request $request): Response
    {
        $hasDraft = $request->user() && AdminDraft::where('admin_user_id', $request->user()->getAuthIdentifier())->exists();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $message = 'You were signed out because you were inactive for '.$this->settings->idleMinutes().' minutes. Please sign in again.'
            .($hasDraft ? ' Your unsaved changes were saved as a draft and will be restored when you sign in.' : '');

        if ($request->expectsJson()) {
            $request->session()->flash('notice', $message);

            return response()->json(['expired' => true, 'redirect' => LoginAddress::url()], 401);
        }

        return redirect(LoginAddress::url())->with('notice', $message);
    }
}
