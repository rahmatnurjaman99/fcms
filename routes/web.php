<?php

use App\Http\Controllers\GoogleOAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('web')->group(function () {
    Route::get('/auth/google', [
        GoogleOAuthController::class,
        'redirect',
    ])->name('oauth.google.redirect');

    Route::get('/auth/google/callback', [
        GoogleOAuthController::class,
        'callback',
    ])->name('oauth.google.callback');
});
