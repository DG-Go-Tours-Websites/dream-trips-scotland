<?php

use App\Http\Middleware\CaptureAttribution;
use App\Http\Middleware\CountVisit;
use App\Http\Middleware\HideFromSearchEngines;
use App\Http\Middleware\SecurityHeaders;
use App\Support\CookieChoice;
use App\Support\Security\LoginAddress;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: fn () => Route::middleware('web')->prefix('admin')->name('admin.')->group(__DIR__.'/../routes/admin.php'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [HideFromSearchEngines::class, SecurityHeaders::class, CaptureAttribution::class, CountVisit::class]);
        $middleware->encryptCookies(except: [CookieChoice::COOKIE, 'export_token']); // read by the cookie banner and the admin export button
        // With a secret sign-in address, a visitor who opens /admin/... gets "not found", not a redirect that gives it away.
        $middleware->redirectGuestsTo(fn () => LoginAddress::isCustom() ? throw new NotFoundHttpException : LoginAddress::url());
        // Behind a host or CDN proxy the visitor's address (used by the sign-in lockout) is in X-Forwarded-For. Set TRUSTED_PROXIES to '*' or a comma list of proxy addresses.
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // An expired page (CSRF token) returns to the form with a message instead of an error screen.
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 && $request->isMethod('POST')) {
                return back()->withInput($request->except('_token', 'password', 'password_confirmation'))
                    ->with($request->is('admin', 'admin/*') ? 'error' : 'enquiry_expired', 'Your page had expired. Please try again.');
            }
        });
    })->create();
