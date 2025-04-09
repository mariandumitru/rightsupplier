<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PendingSubcategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RedirectIfUserNotAdmin;
use App\Http\Middleware\RedirectIfUserNotClient;
use Illuminate\Support\Facades\Route;

//ADMIN
Route::group(
    [
        'prefix' => '/admin',
        'middleware' => RedirectIfUserNotAdmin::class,
    ],
    function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');

        Route::group(['prefix' => '/campaigns'],
            function () {
                Route::get('/', [CampaignController::class, 'index'])->name('campaigns.index');
                Route::get('/create', [CampaignController::class, 'create'])->name('campaign.create');
                Route::post('/', [CampaignController::class, 'store'])->name('campaign.store');
            }
        );

        //users
        Route::group(['prefix' => '/users'],
            function () {
                Route::get('/suppliers', [UserController::class, 'listSuppliers'])->name('admin.users.suppliers');
                Route::get('/clients', [UserController::class, 'listClients'])->name('admin.users.clients');
                Route::delete('/{id}', [UserController::class, 'delete'])->name('admin.users.delete');
            }
        );

        //email previews
        Route::get('preview/{emailName}', [MailController::class, 'previewEmail'])->name('preview.email');
        Route::get('send/invitation', [MailController::class, 'testEmail'])->name('invitation.email');

        Route::group(['prefix' => '/send-emails'],
            function () {
                Route::get('/show', [MailController::class, 'showEmailForm'])->name('show.emails.form');
                Route::post('/', [MailController::class, 'sendEmail'])->name('emails.send');
            }
        );

        Route::group(['prefix' => '/emails'],
            function () {
                Route::get('/', [MailController::class, 'adminEmailsIndex'])->name('admin.emails.index');
                Route::group(['prefix' => '/invitations'],
                    function () {
                        Route::get('/create', [NotificationController::class, 'createMembershipInvitation'])->name('membership_invitation.create');
                        Route::post('/', [NotificationController::class, 'storeMembershipInvitation'])->name('membership_invitation.store');
                    }
                );
            }
        );

        Route::group(['prefix' => '/admin-categories'], function () {
            Route::get('/', [CategoryController::class, 'indexForAmin'])->name('admin.categories.index');
            Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
            Route::post('/', [CategoryController::class, 'store'])->name('category.store');
            Route::get('/{slug}', [CategoryController::class, 'showForAdmin'])->name('category.show');
            Route::patch('/{id}', [CategoryController::class, 'update'])->name('category.update');
        });

        Route::group(['prefix' => '/subcategories'], function () {
            Route::get('/create/{categoryId}', [SubcategoryController::class, 'create'])->name('subcategory.create');
            Route::post('/', [SubcategoryController::class, 'store'])->name('subcategory.store');
            Route::patch('/', [SubcategoryController::class, 'update'])->name('subcategory.update');
            Route::delete('/{id}', [SubcategoryController::class, 'delete'])->name('subcategory.delete');

            Route::group(['prefix' => '/pending'], function () {
                Route::get('/', [PendingSubcategoryController::class, 'index'])->name('pending-subcategory.index');
                Route::get('/create/{pendingSubcategoryId}', [SubcategoryController::class, 'createFromPendingSubcategory'])->name('create-from-pending-subcategory');
                Route::post('/', [SubcategoryController::class, 'storeFromPendingSubcategory'])->name('store-from-pending-subcategory');
            });
        });

        Route::get('searches', [SearchController::class, 'index'])->name('searches.index');
        Route::get('messages', [ContactMessageController::class, 'index'])->name('contact.messages.admin.index');

        Route::group(
            ['prefix' => '/demands', 'middleware' => RedirectIfUserNotClient::class],
            function () {
                Route::get('/', [DemandController::class, 'indexForAdmin'])->name('admin.demands.index');
                Route::get('/create/{categoryId}/{companyId}', [DemandController::class, 'createByAdmin'])->name('admin.demands.create');
                Route::post('/', [DemandController::class, 'storeByAdmin'])->name('admin.demands.store');
            }
        );

        Route::group(
            ['prefix' => '/stats', 'middleware' => RedirectIfUserNotClient::class],
            function () {
                Route::get('/', [StatsController::class, 'index'])->name('admin.stats.index');
                Route::get('/suppliers-without-offers', [StatsController::class, 'showSuppliersWithoutOffers'])->name('admin.stats.showSuppliersWithoutOffers');
                Route::get('/buyers-without-demands', [StatsController::class, 'showBuyersWithoutDemands'])->name('admin.stats.showBuyersWithoutDemands');
            }
        );
    }
);
