<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Support\Security\LoginAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiry')->name('enquiry.store');

// The admin sign-in form posts back to its own address. Only the secret address set in the Security tab
// answers; any other address is "not found" (GET is handled by PageController@show).
Route::post('/{slug}', fn (Request $request, string $slug) => LoginAddress::matches($slug) ? app()->call([app(AuthController::class), 'store']) : abort(404))
    ->where('slug', '(?!admin$)[A-Za-z0-9-]+')->name('login.custom');

// Keep these two last: pages, articles and old addresses.
// "admin" is left for the staff area, whose routes are registered after these.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '(?!admin$)[A-Za-z0-9-]+')->name('page');
Route::fallback([PageController::class, 'missing']);
