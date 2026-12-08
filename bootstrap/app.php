<?php

use App\Http\Middleware\CaptureAttribution;
use App\Http\Middleware\HideFromSearchEngines;
use App\Http\Middleware\SecurityHeaders;
use App\Support\CookieChoice;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: fn () => Route::middleware('web')->prefix('admin')->name('admin.')->group(__DIR__.'/../routes/admin.php'),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [HideFromSearchEngines::class, SecurityHeaders::class, CaptureAttribution::class]);
        $middleware->encryptCookies(except: [CookieChoice::COOKIE, 'export_token']); // read by the cookie banner and the admin export button
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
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
