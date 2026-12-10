<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Restoring, deleting for good and managing accounts: Admins only, Editors get 403. */
class AdminsOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Only an Admin can do this.');

        return $next($request);
    }
}
