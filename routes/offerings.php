<?php

use App\Http\Controllers\OfferingController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/offerings'], function () {
    Route::get('/', [OfferingController::class, 'index'])->name('offerings.index');
    Route::delete('/{id}', [OfferingController::class, 'delete'])->name('offering.delete');
});
