<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BillingProfileController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\CreditsHistoryController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ImpersonationController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NewsLetterSubscriberController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PendingSubcategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\TransactionsHistoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// routes/web.php
Route::post('stripe/webhook', [StripeWebhookController::class, 'handleWebhook'])->name('stripe.webhook');

Route::get('/send-sendgrid-email', [MailController::class, 'sendSendgridEmail']);
Route::post('/language-switch', [LanguageController::class, 'switchLanguage'])->name('language.switch');

require __DIR__ . '/pages.php';

require __DIR__ . '/contact.php';

require __DIR__ . '/account.php';

require __DIR__ . '/categories.php';

require __DIR__ . '/guest_offer.php';

require __DIR__ . '/guest_demands.php';

Route::post('/newsletter/subscribe', [NewsLetterSubscriberController::class, 'storeSubscriber'])->name('store.newsletter.subscriber');
Route::get('/newsletter/subscribe-success', [NewsLetterSubscriberController::class, 'showSubscribedSuccess'])->name('newsletter.subscribe.success');

Route::group(['prefix' => '/blog'], function () {
    Route::get('/', [PostController::class, 'index'])->name('blog.posts.index');
    Route::get('/{slug}', [PostController::class, 'show'])->name('blog.posts.show');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PagesController::class, 'showDashboard'])->name('pages.dashboard');

    Route::post('pending-subcategories', [PendingSubcategoryController::class, 'store'])->name('pending-subcategory.store');

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');

    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');

    Route::get('/generate-image/{text}/{width}/{height}', [ImageController::class, 'generateImage'])->name('generate-image');

    Route::get('/activate-account', [AccountController::class, 'showActivateAccount'])->name('activate.account');

    Route::post('stop-impersonation', [ImpersonationController::class, 'stop'])->name('impersonate.stop');

    Route::get('bonuses', [BonusController::class, 'index'])->name('bonuses.index');

    Route::get('billing-profile', [BillingProfileController::class, 'create'])->name('billing-profile.create');
    Route::post('billing-profile', [BillingProfileController::class, 'store'])->name('billing-profile.store');

    Route::get('credits-history', [CreditsHistoryController::class, 'index'])
         ->name('user.credits-history');

    Route::get('transactions-history', [TransactionsHistoryController::class, 'index'])
         ->name('user.transactions-history');

    require __DIR__ . '/opportunities.php';

    require __DIR__ . '/leads.php';

    require __DIR__ . '/notifications.php';

    require __DIR__ . '/profile.php';

    require __DIR__ . '/users.php';

    require __DIR__ . '/roles.php';

    require __DIR__ . '/demands.php';

    require __DIR__ . '/offerings.php';

    require __DIR__ . '/companies.php';

    require __DIR__ . '/checkout.php';

    require __DIR__ . '/payment.php';

    require __DIR__ . '/search.php';

    require __DIR__ . '/settings.php';

    //Admin
    require __DIR__ . '/admin.php';

});

//GOOGLE
require __DIR__ . '/google.php';

Route::fallback(function () {
    return view('errors.not_found');
});

require __DIR__ . '/auth.php';
