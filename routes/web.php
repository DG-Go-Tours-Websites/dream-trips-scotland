<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Placeholder until build phase 3: nothing is stored or sent, and the visitor is told so.
Route::post('/enquiry', fn () => back()->withInput()->with('enquiry_unavailable', true))
    ->middleware('throttle:10,1')
    ->name('enquiry.store');
