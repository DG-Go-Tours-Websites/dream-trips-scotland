<?php

/*
 * The staff area. Loaded in bootstrap/app.php with the "web" middleware,
 * the "/admin" prefix and "admin." route names.
 */

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\GhlController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\RecaptchaController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SheetsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\RecordAdminActivity;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'create'])->name('login');
    Route::post('login', [AuthController::class, 'store'])->name('login.store');
});

// Every change made in here is written to the History tab automatically.
Route::middleware(['auth', 'auth.session', RecordAdminActivity::class])->group(function () {
    Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    // Read-only: there are no routes to change or remove entries.
    Route::get('history', HistoryController::class)->name('history');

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

    Route::controller(GhlController::class)->prefix('gohighlevel')->name('ghl.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('test', 'test')->name('test');
        Route::post('fields', 'setup')->name('setup');
    });

    Route::controller(SheetsController::class)->prefix('google-sheets')->name('sheets.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('generate', 'generate')->name('generate');
        Route::post('test', 'test')->name('test');
        Route::post('backfill', 'backfill')->name('backfill');
    });
    Route::post('enquiries/{enquiry}/sheet', [SheetsController::class, 'resend'])->name('enquiries.sheet');

    Route::controller(RecaptchaController::class)->prefix('recaptcha')->name('recaptcha.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::post('check', 'check')->name('check');
    });

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::resource('users', UserController::class)->except('show');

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
