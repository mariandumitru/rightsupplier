<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\RobotsController;
use Illuminate\Support\Facades\Route;

Route::get('/landing', [PagesController::class, 'showLandingPage']);

Route::get('/robots.txt', [RobotsController::class, 'index']);

Route::get('/test_page', [PagesController::class, 'testPage']);

Route::get('/', [PagesController::class, 'showHomepage'])->name('pages.home');
Route::get('/pricing', [PagesController::class, 'showLeadCost'])->name('pricing');
Route::get('/credits', [PagesController::class, 'showCredits'])->name('pages.credits');
Route::get('/how-it-works', [PagesController::class, 'showHowItWorks'])->name('how_it_works');
Route::get('/how-it-works/sellers', [PagesController::class, 'showHowItWorksForSuppliers'])->name('how_it_works.sellers');
Route::get('/how-it-works/buyers', [PagesController::class, 'showHowItWorksForOwners'])->name('how_it_works.buyers');

Route::get('/about', [PagesController::class, 'showAbout'])->name('about');

Route::group(['prefix' => '/errors'], function () {
    Route::get('/register', [PagesController::class, 'showRegisterError'])->name('register.error');
    Route::get('/generic', [PagesController::class, 'showGenericError'])->name('error.generic');
});

Route::get('/advertising-policy', [PagesController::class, 'showAdvertising'])->name('advertising');
Route::get('/terms-conditions', [PagesController::class, 'showTermsAndConditions'])->name('terms.conditions');
Route::get('/cookie-policy', [PagesController::class, 'showCookie'])->name('cookie');
Route::get('/copyright-policy', [PagesController::class, 'showCopyright'])->name('copyright');
Route::get('/branding-policy', [PagesController::class, 'showBranding'])->name('branding');
Route::get('/general-policies', [PagesController::class, 'showGeneralPolicies'])->name('general.policies');
Route::get('/privacy-policy', [PagesController::class, 'showPrivacy'])->name('privacy');
