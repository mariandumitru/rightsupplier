<?php

use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::group(
    ['prefix' => '/stats'],
    function () {
        Route::get('/', [StatsController::class, 'index'])->name('admin.stats.index');
        Route::get('/suppliers-without-offers', [StatsController::class, 'showSuppliersWithoutOffers'])->name('admin.stats.showSuppliersWithoutOffers');
        Route::get('/buyers-without-demands', [StatsController::class, 'showBuyersWithoutDemands'])->name('admin.stats.showBuyersWithoutDemands');
    }
);
