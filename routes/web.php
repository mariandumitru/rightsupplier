<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OfferingController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\UserController;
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

Route::get('/', [PagesController::class, 'showHomepage'])->name('pages.home');
Route::get('/pricing', [PagesController::class, 'showPricing'])->name('pages.pricing');
Route::get('/credits', [PagesController::class, 'showCredits'])->name('pages.credits');

Route::group(['prefix' => '/errors'], function () {
    Route::get('/register', [PagesController::class, 'showRegisterError'])->name('register.error');
});

Route::post('/language-switch', [LanguageController::class, 'switchLanguage'])->name('language.switch');

Route::middleware('auth')->group(function () {
    //pages
    Route::get('/dashboard', [PagesController::class, 'showDashboard'])->name('pages.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group(['prefix' => '/users'], function () {
        Route::get('/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('/update', [UserController::class, 'update'])->name('user.update');
    });

    Route::group(['prefix' => '/categories'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/{id}', [CategoryController::class, 'show'])->name('category.show');
    });

    Route::group(['prefix' => '/leads'], function () {
        Route::get('/', [LeadController::class, 'index'])->name('leads.index');
    });

    Route::group(['prefix' => '/demands'], function () {
        Route::get('/', [DemandController::class, 'index'])->name('demands.index');
        Route::post('/', [DemandController::class, 'store'])->name('demand.store');
        Route::delete('/{id}', [DemandController::class, 'delete'])->name('demand.delete');
    });

    Route::group(['prefix' => '/offerings'], function () {
        Route::get('/', [OfferingController::class, 'index'])->name('offerings.index');
        Route::get('/create', [OfferingController::class, 'create'])->name('offerings.create');
        Route::post('/', [OfferingController::class, 'store'])->name('offerings.store');
        Route::delete('/{categoryId}', [OfferingController::class, 'delete'])->name('offering.delete');
    });

    //companies
    Route::group(['prefix' => '/companies'], function () {
        Route::get('/', [CompanyController::class, 'index'])->name('companies');
        Route::patch('/update', [CompanyController::class, 'update'])->name('company.update');
        Route::post('/', [CompanyController::class, 'store'])->name('company.store');
        Route::get('/{id}', [CompanyController::class, 'show'])->name('company.show');
    });

    Route::get('/credits-checkout-10', [PaymentController::class, 'showCreditsCheckout10'])->name('credits.checkout-10');
    Route::get('/credits-checkout-20', [PaymentController::class, 'showCreditsCheckout20'])->name('credits.checkout-20');
    Route::get('/credits-checkout-50', [PaymentController::class, 'showCreditsCheckout50'])->name('credits.checkout-50');
    Route::post('/process-pay-per-lead', [PaymentController::class, 'purchaseLead'])->name('process-payment');
    Route::post('/process-payment', [PaymentController::class, 'purchaseCredits'])->name('process-credits-payment');
    Route::post('/pay-with-credits', [PaymentController::class, 'payWithCredits'])->name('pay_with_credits');
    Route::get('/fail', [PaymentController::class, 'showFailPage'])->name('process-payment.fail');

    //purchases
    Route::group(['prefix' => '/purchases'], function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/payment/complete', [PaymentController::class, 'completePayment'])->name('payment.complete');
    });

    Route::get('/credits/complete/{price}', [PaymentController::class, 'completeCreditPurchase'])->name('credits.complete');

});

require __DIR__ . '/auth.php';
