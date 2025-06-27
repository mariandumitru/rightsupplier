<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/admin-categories'], function () {
    Route::get('/', [CategoryController::class, 'indexForAmin'])->name('admin.categories.index');
    Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/{slug}', [CategoryController::class, 'showForAdmin'])->name('category.show');
    Route::patch('/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/{category}', [CategoryController::class, 'delete'])->name('category.delete');
});
