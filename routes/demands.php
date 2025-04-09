<?php

use App\Http\Controllers\DemandController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/demands'], function () {
    Route::get('/', [DemandController::class, 'index'])->name('demands.index');
    Route::patch('/{id}', [DemandController::class, 'update'])->name('demand.update');
    Route::delete('/{id}', [DemandController::class, 'delete'])->name('demand.delete');
});
