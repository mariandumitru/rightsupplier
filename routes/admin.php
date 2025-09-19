<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\CreditsHistoryController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\TransactionsHistoryController;
use App\Http\Middleware\RedirectIfUserNotAdmin;
use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix' => '/admin',
        'middleware' => RedirectIfUserNotAdmin::class,
    ],
    function () {
        Route::get('/invoice-test', [FileController::class, 'generatePdf']);

        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('searches', [SearchController::class, 'index'])->name('searches.index');
        Route::get('messages', [ContactMessageController::class, 'index'])->name('contact.messages.admin.index');
        Route::post('impersonate/{user}', [ImpersonationController::class, 'start'])->name('impersonate.start');

        Route::patch('add-credit', [CreditController::class, 'allocateCredit'])->name('admin.users.add-credits');
        Route::get('{user}/credits-history', [CreditsHistoryController::class, 'adminIndex'])
             ->name('admin.users.credits-history');

        Route::get('{user}/transactions-history', [TransactionsHistoryController::class, 'adminIndex'])
             ->name('admin.users.transactions-history');

        Route::get('invoices/create', [InvoiceController::class, 'createForSpv'])->name('invoice.create-for-spv');
        Route::post('invoices/call-oblio', [InvoiceController::class, 'createInvoice'])->name('invoice.call-oblio');

        require __DIR__ . '/admin_campaigns.php';

        require __DIR__ . '/admin_users.php';

        require __DIR__ . '/admin_emails.php';

        require __DIR__ . '/admin_categories.php';

        require __DIR__ . '/admin_subcategories.php';

        require __DIR__ . '/admin_demands.php';

        require __DIR__ . '/admin_stats.php';

        Route::group(['prefix' => 'blog'], function () {
            Route::group(['prefix' => 'posts'], function () {
                Route::get('/', [PostController::class, 'adminIndex'])->name('admin.posts');
                Route::get('/create', [PostController::class, 'create'])->name('posts.create');
                Route::get('/create-conclusion/{id}', [PostController::class, 'creteConclusion'])->name('posts.create_conclusion');
                Route::post('/', [PostController::class, 'store'])->name('posts.store');
                Route::get('/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
                Route::patch('/store-conclusion', [PostController::class, 'storeConclusion'])->name('posts.store_conclusion');
                Route::patch('/', [PostController::class, 'update'])->name('posts.update');
                Route::get('/{slug}', [PostController::class, 'adminShow'])->name('admin.posts.show');
                Route::delete('/{id}', [PostController::class, 'delete'])->name('posts.delete');

                Route::group(['prefix' => '/sections'], function () {
                    Route::get('/{postId}', [SectionController::class, 'index'])->name('sections.index');
                    Route::get('/create/{postId}', [SectionController::class, 'create'])->name('sections.create');
                    Route::post('/', [SectionController::class, 'storeBatch'])->name('sections.store');
                    Route::get('/{id}/edit', [SectionController::class, 'edit'])->name('sections.edit');
                    Route::patch('/', [SectionController::class, 'update'])->name('sections.update');
                    Route::delete('/{id}', [SectionController::class, 'delete'])->name('sections.delete');
                });
            });
        });
    }
);
