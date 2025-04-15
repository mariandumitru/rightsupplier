<?php

use App\Http\Controllers\DemandController;
use App\Http\Middleware\RedirectIfUserNotClient;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => '/demands', 'middleware' => RedirectIfUserNotClient::class],
    function () {
        Route::get('/{companyId}', [DemandController::class, 'indexForAdmin'])->name('admin.demands.index');
        Route::get('/create/{categoryId}/{companyId}', [DemandController::class, 'createByAdmin'])->name('admin.demands.create');
        Route::post('/', [DemandController::class, 'storeByAdmin'])->name('admin.demands.store');
    }
);
