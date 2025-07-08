<?php

use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/checkout/credits', [CheckoutController::class, 'showCreditsCheckout'])->name('credits.checkout');
Route::get('/lead-checkout/{leadId}', [CheckoutController::class, 'showLeadCheckout'])->name('lead.checkout');
