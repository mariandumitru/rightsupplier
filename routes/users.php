<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/users'], function () {
    Route::post('/upload-profile-image', [UserController::class, 'uploadProfileImage'])->name('profile-image.store');
    Route::post('/toggle-role', [UserController::class, 'toggleRole'])->name('user.toggle-role');
    Route::patch('/{id}', [UserController::class, 'toggleActive'])->name('user.toggle.activate');
});

Route::group(['prefix' => '/user'], function () {
    Route::get('/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::patch('/update', [UserController::class, 'update'])->name('user.update');
});
