<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

Route::post('/enquiry', [EnquiryController::class, 'store'])->middleware('throttle:enquiry')->name('enquiry.store');

// Keep these two last: pages, articles and old addresses.
// "admin" is left for the staff area, whose routes are registered after these.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '(?!admin$)[A-Za-z0-9-]+')->name('page');
Route::fallback([PageController::class, 'missing']);
