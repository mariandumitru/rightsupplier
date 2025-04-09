<?php

use App\Http\Controllers\Auth\SocialLoginController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/roles'], function () {
    Route::get('/choose/{userId}', [SocialLoginController::class, 'chooseRole'])->name('choose.role');
    Route::post('/store', [SocialLoginController::class, 'storeRole'])->name('store.role');
});
