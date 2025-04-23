<?php

use App\Http\Controllers\OpportunityController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/opportunities'], function () {
    Route::get('locked', [OpportunityController::class, 'lockedIndex'])->name('opportunities.locked.index');
    Route::get('unlocked', [OpportunityController::class, 'unlockedIndex'])->name('opportunities.unlocked.index');
});

