<?php

use App\Http\Controllers\CampaignController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/campaigns'],
    function () {
        Route::get('/', [CampaignController::class, 'index'])->name('campaigns.index');
        Route::get('/create', [CampaignController::class, 'create'])->name('campaign.create');
        Route::post('/', [CampaignController::class, 'store'])->name('campaign.store');
    }
);
