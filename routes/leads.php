<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/leads'], function () {
    Route::get('locked', [LeadController::class, 'lockedIndex'])->name('leads.locked.index');
    Route::get('unlocked', [LeadController::class, 'unlockedIndex'])->name('leads.unlocked.index');
});

Route::group(['prefix' => '/admin-leads'], function () {
    Route::get('locked/{company}', [LeadController::class, 'lockedIndexPerSeller'])->name('leads-per-seller.locked.index');
    Route::get('unlocked/{company}', [LeadController::class, 'unlockedIndexPerSeller'])->name('leads-per-seller.unlocked.index');
});
