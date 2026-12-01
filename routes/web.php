<?php

use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/package/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Placeholder until build phase 3: nothing is stored or sent, and the visitor is told so.
Route::post('/enquiry', fn () => back()->withInput()->with('enquiry_unavailable', true))
    ->middleware('throttle:10,1')
    ->name('enquiry.store');

// Keep these two last: pages, articles and old addresses.
Route::get('/{slug}', [PageController::class, 'show'])->where('slug', '[A-Za-z0-9-]+')->name('page');
Route::fallback([PageController::class, 'missing']);
