<?php

use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/credits-checkout-45', [CheckoutController::class, 'showCreditsCheckout45'])->name('credits.checkout-45');
Route::get('/credits-checkout-80', [CheckoutController::class, 'showCreditsCheckout80'])->name('credits.checkout-80');
Route::get('/credits-checkout-350', [CheckoutController::class, 'showCreditsCheckout350'])->name('credits.checkout-350');
Route::get('/lead-checkout/{leadId}', [CheckoutController::class, 'showLeadCheckout'])->name('lead.checkout');
