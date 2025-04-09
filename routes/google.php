<?php

use App\Http\Controllers\Auth\SocialLoginController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/google'], function () {
    Route::get('/redirect', [SocialLoginController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/callback', [SocialLoginController::class, 'handleGoogleCallback'])->name('google.callback');
});
