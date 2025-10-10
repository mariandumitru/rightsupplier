<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\CreditsHistoryController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TransactionsHistoryController;
use App\Http\Middleware\RedirectIfUserNotAdmin;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\Payments\Restrictions as PaymentRestrictions;

Route::group(
    [
        'prefix' => '/admin',
        'middleware' => RedirectIfUserNotAdmin::class,
    ],
    function () {
        Route::get('/payments/restrictions', PaymentRestrictions::class)->name('admin.payments.restrictions');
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

        require __DIR__ . '/blog.php';
    }
);
