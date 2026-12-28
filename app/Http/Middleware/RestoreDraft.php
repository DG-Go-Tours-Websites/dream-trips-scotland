<?php

namespace App\Http\Middleware;

use App\Models\AdminDraft;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Opening a page whose unsaved changes were kept as a draft (inactivity sign-out) fills its form with them,
 * the same way a form is refilled after a validation error: through old(). The draft stays until the form
 * is saved or the person discards it, and nothing on the website changes until they press Save.
 */
class RestoreDraft
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $request->isMethod('GET') || $request->expectsJson() || $request->session()->hasOldInput()) {
            return $next($request);
        }

        $draft = AdminDraft::forPath((int) $user->getAuthIdentifier(), $request->getRequestUri());
        if (! $draft) {
            return $next($request);
        }

        // Put, not flash: it must not reach the next page. It is removed again once this page has been built.
        $request->session()->put('_old_input', $draft->fields);
        view()->share('restoredDraft', $draft);

        try {
            return $next($request);
        } finally {
            $request->session()->forget('_old_input');
        }
    }
}
