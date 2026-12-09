<?php

namespace App\Http\Middleware;

use App\Support\Security\LoginAddress;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** The usual /admin/login does not exist once the Security tab has set a secret sign-in address. */
class EnsureDefaultLoginAddress
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if(LoginAddress::isCustom(), 404);

        return $next($request);
    }
}
