<?php

use App\Http\Controllers\PendingSubcategoryController;
use App\Http\Controllers\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/subcategories'], function () {
    Route::get('/create/{categoryId}', [SubcategoryController::class, 'create'])->name('subcategory.create');
    Route::post('/', [SubcategoryController::class, 'store'])->name('subcategory.store');
    Route::patch('/', [SubcategoryController::class, 'update'])->name('subcategory.update');
    Route::delete('/{id}', [SubcategoryController::class, 'delete'])->name('subcategory.delete');

    Route::group(['prefix' => '/pending'], function () {
        Route::get('/', [PendingSubcategoryController::class, 'index'])->name('pending-subcategory.index');
        Route::get('/create/{pendingSubcategoryId}', [SubcategoryController::class, 'createFromPendingSubcategory'])->name('create-from-pending-subcategory');
        Route::post('/', [SubcategoryController::class, 'storeFromPendingSubcategory'])->name('store-from-pending-subcategory');
    });
});
