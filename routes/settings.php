<?php

use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/settings'], function () {
    Route::get('/', [SettingController::class, 'index'])->name('settings.index');
    Route::patch('/', [SettingController::class, 'update'])->name('settings.update');
});
