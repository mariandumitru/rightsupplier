<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StatsController;
use App\Http\Middleware\RedirectIfUserNotAdmin;
use App\Http\Middleware\RedirectIfUserNotClient;
use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix' => '/admin',
        'middleware' => RedirectIfUserNotAdmin::class,
    ],
    function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('searches', [SearchController::class, 'index'])->name('searches.index');
        Route::get('messages', [ContactMessageController::class, 'index'])->name('contact.messages.admin.index');
        Route::post('impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');

        require __DIR__ . '/admin_campaigns.php';

        require __DIR__ . '/admin_users.php';

        require __DIR__ . '/admin_emails.php';

        require __DIR__ . '/admin_categories.php';

        require __DIR__ . '/admin_subcategories.php';

        require __DIR__ . '/admin_demands.php';

        require __DIR__ . '/admin_stats.php';
    }
);
