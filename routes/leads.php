<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/leads'], function () {
    Route::get('/', [LeadController::class, 'index'])->name('leads.index');
    Route::get('locked', [LeadController::class, 'lockedIndex'])->name('leads.locked.index');
    Route::get('unlocked', [LeadController::class, 'unlockedIndex'])->name('leads.unlocked.index');
    Route::get('old', [LeadController::class, 'indexOld'])->name('leads.index.old');
});

