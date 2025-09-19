<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/process-pay-per-lead', [PaymentController::class, 'payForLead'])->name('process-payment');

Route::post('/process-credits-payment', [PaymentController::class, 'payForCredits'])->name('process-credits-payment');

Route::get('/credits/complete', [PaymentController::class, 'finishCreditPayment'])->name('credits.complete');

Route::get('/payment/complete', [PaymentController::class, 'finishLeadPayment'])->name('payment.complete');

Route::post('/pay-with-credits', [PaymentController::class, 'payForLeadWithCredit'])->name('pay_with_credits');

Route::get('/fail', [PaymentController::class, 'showPaymentFailedPage'])->name('process-payment.fail');

Route::post('/create-customer-portal-session', [PaymentController::class, 'showBillingPortal'])->name('billing.portal.session');
