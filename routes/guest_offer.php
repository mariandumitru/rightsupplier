<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OfferingController;
use Illuminate\Support\Facades\Route;

Route::get('/offering-categories', [CategoryController::class, 'offeringIndex'])->name('offering_categories');

Route::group(['prefix' => '/offerings'], function () {
    Route::get('/create/{categorySlug}', [OfferingController::class, 'create'])->name('offerings.create');
    Route::post('/', [OfferingController::class, 'store'])->name('offerings.store');
});

Route::group(['prefix' => '/temp-offers'], function () {
    Route::get('/', [OfferingController::class, 'tempIndex'])->name('offering.temp.index');
    Route::post('/', [OfferingController::class, 'storeFromTemp'])->name('offerings.store.from-temp');
    Route::delete('/{id}', [OfferingController::class, 'deleteTemp'])->name('offerings.delete.temp');
});
