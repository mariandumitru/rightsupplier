<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LeadController;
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
    Route::get('/dashboard', [PagesController::class, 'showDashboard'])->name('pages.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group(['prefix' => '/users'], function () {
        Route::get('/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('/update', [UserController::class, 'update'])->name('user.update');
    });

    Route::group(['prefix' => '/categories'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('categories.index');

        Route::get('/offered', [CategoryController::class, 'listMyOfferedCategories'])->name('categories.list.offered');
        Route::get('/requested', [CategoryController::class, 'listMyRequestedCategories'])->name('categories.list.requested');

        Route::get('/offer', [CategoryController::class, 'showOfferCategories'])->name('categories.show.offer');
        Route::post('/offer', [CategoryController::class, 'offerCategories'])->name('categories.offer');
        Route::get('/request', [CategoryController::class, 'showRequestCategories'])->name('categories.show.request');
        Route::post('/request', [CategoryController::class, 'requestCategories'])->name('categories.request');

        Route::get('/{id}', [CategoryController::class, 'show'])->name('category.show');
    });

    Route::group(['prefix' => '/leads'], function () {
        Route::get('/leads', [LeadController::class, 'listMyLeads'])->name('leads.list');
    });

    //companies
    Route::group(['prefix' => '/companies'], function () {
        Route::get('/', [CompanyController::class, 'index'])->name('companies');
        Route::patch('/update', [CompanyController::class, 'update'])->name('company.update');
        Route::post('/', [CompanyController::class, 'store'])->name('company.store');
        Route::get('/{id}', [CompanyController::class, 'show'])->name('company.show');
    });
});

require __DIR__ . '/auth.php';
