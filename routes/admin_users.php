<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/users'],
    function () {
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/suppliers', [UserController::class, 'listSuppliers'])->name('admin.users.suppliers');
        Route::get('/clients', [UserController::class, 'listClients'])->name('admin.users.clients');
        Route::delete('/{id}', [UserController::class, 'delete'])->name('admin.users.delete');
    }
);
