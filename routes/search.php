<?php

use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/search'], function () {
    Route::get('/results', [SearchController::class, 'showResults'])->name('search.results');
    Route::post('/', [SearchController::class, 'globalSearch'])->name('search.global');
});

