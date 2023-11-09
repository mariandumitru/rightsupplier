<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PagesController::class, 'renderHomepage'])->name('pages.home');

Route::middleware('auth')->group(function () {
    //pages
    Route::get('/dashboard', [PagesController::class, 'renderDashboard'])->name('pages.dashboard');
    Route::get('/my-products-and-services', [PagesController::class, 'renderMyProductAndServices'])
         ->name('my.products.services');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group(['prefix' => '/users'], function () {
        Route::get('/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('/update', [UserController::class, 'update'])->name('user.update');
    });

    Route::group(['prefix' => '/categories'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
    });
});

require __DIR__.'/auth.php';
