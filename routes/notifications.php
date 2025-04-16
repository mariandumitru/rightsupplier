<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/notifications'], function () {
    Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/{notification}', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});
