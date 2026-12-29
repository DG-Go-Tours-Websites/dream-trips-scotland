<?php

/*
 * The staff area. Loaded in bootstrap/app.php with the "web" middleware,
 * the "/admin" prefix and "admin." route names.
 */

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CacheController;
use App\Http\Controllers\Admin\CodeSnippetController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DraftController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GhlController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\RecaptchaController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SheetsController;
use App\Http\Controllers\Admin\TrashController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\AdminsOnly;
use App\Http\Middleware\EnforceIdleTimeout;
use App\Http\Middleware\EnforceStrongSignIn;
use App\Http\Middleware\EnsureDefaultLoginAddress;
use App\Http\Middleware\RecordAdminActivity;
use App\Http\Middleware\RestoreDraft;
use Illuminate\Support\Facades\Route;

// With a secret sign-in address set (Security tab) these two answer 404; the form is served at that address instead (routes/web.php).
Route::middleware(['guest', EnsureDefaultLoginAddress::class])->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');
});

// The steps after a correct password, and passkey sign-in. Each needs the earlier step, so they give nothing away.
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('two-factor', 'challenge')->name('two-factor');
    Route::post('two-factor', 'verifyChallenge')->name('two-factor.verify');
    Route::post('passkey/options', 'passkeyOptions')->name('passkey.options');
    Route::post('passkey/login', 'passkeyLogin')->name('passkey.login');
});

// Every change made in here is written to the History tab automatically.
Route::middleware(['auth', 'auth.session', EnforceIdleTimeout::class, EnforceStrongSignIn::class, RestoreDraft::class, RecordAdminActivity::class])->group(function () {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    // The inactivity timer in the browser: keep-alive counts as activity; status and the draft routes do not.
    Route::post('session/keep-alive', [SessionController::class, 'keepAlive'])->name('session.keep-alive');
    Route::get('session/status', [SessionController::class, 'status'])->name('session.status');
    Route::post('session/draft', [DraftController::class, 'store'])->name('session.draft.store');
    Route::delete('session/draft', [DraftController::class, 'destroy'])->name('session.draft.destroy');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');
    // Entries are read-only: there are no routes to change or remove them. Restoring writes a new one.
    Route::get('history', [HistoryController::class, 'index'])->name('history');
    Route::middleware(AdminsOnly::class)->group(function () {
        Route::get('history/{entry}/restore', [HistoryController::class, 'compare'])->name('history.compare');
        Route::post('history/{entry}/restore', [HistoryController::class, 'restore'])->name('history.restore');
    });

    Route::post('cache/clear', [CacheController::class, 'clear'])->middleware(AdminsOnly::class)->name('cache.clear');

    Route::controller(TrashController::class)->prefix('trash')->name('trash.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::middleware(AdminsOnly::class)->group(function () {
            Route::post('passkey-options', 'passkeyOptions')->name('passkey');
            Route::post('{type}/{id}', 'restore')->whereNumber('id')->name('restore');
            Route::delete('{type}/{id}', 'destroy')->whereNumber('id')->name('destroy');
        });
    });

    Route::controller(EnquiryController::class)->prefix('enquiries')->name('enquiries.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('export', 'export')->name('export');
        Route::get('{enquiry}', 'show')->name('show');
        Route::patch('{enquiry}', 'update')->name('update');
        Route::post('{enquiry}/notes', 'note')->name('notes');
        Route::post('{enquiry}/sync', 'sync')->name('sync');
        Route::delete('{enquiry}', 'destroy')->name('destroy');
    });

    Route::controller(PackageController::class)->prefix('packages')->name('packages.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{package}/edit', 'edit')->name('edit');
        Route::put('{package}', 'update')->name('update');
        Route::post('{package}/duplicate', 'duplicate')->name('duplicate');
        Route::patch('{package}/toggle', 'toggle')->name('toggle');
        Route::patch('{package}/move', 'move')->name('move');
        Route::delete('{package}', 'destroy')->name('destroy');
    });

    Route::controller(PageController::class)->prefix('pages')->name('pages.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{page}/edit', 'edit')->name('edit');
        Route::put('{page}', 'update')->name('update');
    });

    Route::controller(QuizController::class)->prefix('survey')->name('quiz.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('steps', 'storeStep')->name('steps.store');
        Route::put('steps/{step}', 'updateStep')->name('steps.update');
        Route::patch('steps/{step}/move', 'moveStep')->name('steps.move');
        Route::delete('steps/{step}', 'destroyStep')->name('steps.destroy');
        Route::post('steps/{step}/options', 'storeOption')->name('options.store');
        Route::put('options/{option}', 'updateOption')->name('options.update');
        Route::patch('options/{option}/move', 'moveOption')->name('options.move');
        Route::delete('options/{option}', 'destroyOption')->name('options.destroy');
    });

    Route::controller(MediaController::class)->prefix('media')->name('media.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('picker', 'picker')->name('picker');
        Route::post('/', 'store')->name('store');
        Route::get('{media}/edit', 'edit')->name('edit');
        Route::put('{media}', 'update')->name('update');
        Route::delete('{media}', 'destroy')->name('destroy');
    });

    Route::controller(GhlController::class)->middleware(AdminsOnly::class)->prefix('gohighlevel')->name('ghl.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('test', 'test')->name('test');
        Route::post('fields', 'setup')->name('setup');
    });

    Route::controller(SheetsController::class)->middleware(AdminsOnly::class)->prefix('google-sheets')->name('sheets.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('generate', 'generate')->name('generate');
        Route::post('test', 'test')->name('test');
        Route::post('backfill', 'backfill')->name('backfill');
    });
    Route::post('enquiries/{enquiry}/sheet', [SheetsController::class, 'resend'])->name('enquiries.sheet');

    Route::controller(RecaptchaController::class)->middleware(AdminsOnly::class)->prefix('recaptcha')->name('recaptcha.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('check', 'check')->name('check');
    });

    // GoHighLevel, Google Sheets, reCAPTCHA and Security hold keys and sign-in rules, so they are Admins only.

    // The signed-in person's own password, two-step sign-in and passkeys.
    Route::controller(AccountController::class)->prefix('account')->name('account')->group(function () {
        Route::get('/', 'show');
        Route::put('password', 'password')->name('.password');
        Route::post('two-factor', 'startTwoFactor')->name('.two-factor.start');
        Route::post('two-factor/confirm', 'confirmTwoFactor')->name('.two-factor.confirm');
        Route::delete('two-factor/setup', 'cancelTwoFactorSetup')->name('.two-factor.cancel');
        Route::delete('two-factor', 'disableTwoFactor')->name('.two-factor.disable');
        Route::post('two-factor/recovery-codes', 'recoveryCodes')->name('.two-factor.codes');
        Route::post('passkeys/options', 'passkeyOptions')->name('.passkeys.options');
        Route::post('passkeys', 'storePasskey')->name('.passkeys.store');
        Route::delete('passkeys/{passkey}', 'destroyPasskey')->name('.passkeys.destroy');
    });

    Route::controller(SecurityController::class)->middleware(AdminsOnly::class)->prefix('security')->name('security.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('threat-network/test', 'testThreatNetwork')->name('threat.test');
        Route::post('block', 'block')->name('block');
        Route::delete('block/{blockedIp}', 'unblock')->name('unblock');
    });

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Admins only, or an Editor could make themselves an Admin.
    Route::middleware(AdminsOnly::class)->group(function () {
        Route::delete('users/{user}/sign-in-security', [UserController::class, 'resetSecurity'])->name('users.reset-security');
        Route::resource('users', UserController::class)->except('show');
    });

    // Pausing the visitor count is an Admin choice.
    Route::post('analytics/tracking', [AnalyticsController::class, 'tracking'])->middleware(AdminsOnly::class)->name('analytics.tracking');

    // Header & Footer code runs in every visitor's browser: Admins only.
    Route::middleware(AdminsOnly::class)->controller(CodeSnippetController::class)->prefix('header-footer')->name('snippets.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{snippet}/edit', 'edit')->name('edit');
        Route::put('{snippet}', 'update')->name('update');
        Route::patch('{snippet}/toggle', 'toggle')->name('toggle');
        Route::delete('{snippet}', 'destroy')->name('destroy');
    });

    // Simple lists (articles, reviews, staff, ...) share one controller; see App\Admin\ContentTypes.
    Route::controller(ContentController::class)->prefix('content/{type}')->name('content.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{id}/edit', 'edit')->whereNumber('id')->name('edit');
        Route::put('{id}', 'update')->whereNumber('id')->name('update');
        Route::patch('{id}/move', 'move')->whereNumber('id')->name('move');
        Route::delete('{id}', 'destroy')->whereNumber('id')->name('destroy');
    });
});
