<?php

use App\Http\Controllers\ImpersonationController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => '/impersonate'],
    function () {
        Route::post('/start/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');
        Route::post('/stop', [ImpersonationController::class, 'stop'])->name('impersonate.stop');
    }
);
