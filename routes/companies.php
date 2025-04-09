<?php

use App\Http\Controllers\CompanyController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/companies'], function () {
    Route::get('/', [CompanyController::class, 'index'])->name('companies');
    Route::get('/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/', [CompanyController::class, 'store'])->name('company.store');
    Route::get('/{id}', [CompanyController::class, 'show'])->name('company.show');
    Route::get('/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::patch('/update', [CompanyController::class, 'update'])->name('company.update');

    Route::post('/upload-logo-image', [CompanyController::class, 'uploadLogo'])->name('logo-image.store');
});
