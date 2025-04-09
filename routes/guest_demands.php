<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DemandController;
use Illuminate\Support\Facades\Route;

Route::get('/demand-categories', [CategoryController::class, 'demandIndex'])->name('demand_categories');

Route::group(['prefix' => '/demands'], function () {
    Route::get('/create/{categorySlug}', [DemandController::class, 'create'])->name('demands.create');
    Route::post('/', [DemandController::class, 'store'])->name('demand.store');
});

Route::group(['prefix' => '/temp-demands'], function () {
    Route::get('/', [DemandController::class, 'tempIndex'])->name('demand.temp.index');
    Route::post('/', [DemandController::class, 'storeFromTemp'])->name('demand.store.from-temp');
    Route::delete('/{id}', [DemandController::class, 'deleteTemp'])->name('demand.delete.temp');
});
