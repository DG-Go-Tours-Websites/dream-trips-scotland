<?php

namespace App\Http\Middleware;

use App\Support\Security\SecuritySettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * When the Security tab says everyone needs a second step, anyone without an authenticator app or
 * a passkey is sent to their account page to set one up before they can do anything else.
 */
class EnforceStrongSignIn
{
    public function __construct(private SecuritySettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $request->routeIs('admin.account*', 'admin.logout') && $this->settings->requireTwoFactor() && ! $user->hasStrongSignIn()) {
            return redirect()->route('admin.account')->with('error', 'Everyone must now sign in with a second step. Set up an authenticator app or add a passkey below to carry on.');
        }

        return $next($request);
    }
}
