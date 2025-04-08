<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\DemandController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferingController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PendingSubcategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RedirectIfUserNotAdmin;
use App\Http\Middleware\RedirectIfUserNotClient;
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
Route::get('/contact', [ContactMessageController::class, 'show'])->name('contact');
Route::get('/contact-message-sent', [ContactMessageController::class, 'showMessageSent'])->name('contact.message.sent');
Route::post('/contact-message', [ContactMessageController::class, 'store'])->name('contact-message.store');

Route::get('/send-sendgrid-email', [MailController::class, 'sendSendgridEmail']);

Route::group(['prefix' => '/errors'], function () {
    Route::get('/register', [PagesController::class, 'showRegisterError'])->name('register.error');
    Route::get('/generic', [PagesController::class, 'showGenericError'])->name('error.generic');
});

Route::post('/language-switch', [LanguageController::class, 'switchLanguage'])->name('language.switch');

Route::get('/advertising-policy', [PagesController::class, 'showAdvertising'])->name('advertising');
Route::get('/terms-conditions', [PagesController::class, 'showTermsAndConditions'])->name('terms.conditions');
Route::get('/cookie-policy', [PagesController::class, 'showCookie'])->name('cookie');
Route::get('/copyright-policy', [PagesController::class, 'showCopyright'])->name('copyright');
Route::get('/branding-policy', [PagesController::class, 'showBranding'])->name('branding');
Route::get('/general-policies', [PagesController::class, 'showGeneralPolicies'])->name('general.policies');
Route::get('/privacy-policy', [PagesController::class, 'showPrivacy'])->name('privacy');

Route::get('/account-deactivated', [AccountController::class, 'showAccountDeactivatedConfirmationPage'])->name('account.deactivated.page');
Route::get('/account-reactivated', [AccountController::class, 'showAccountReactivatedConfirmationPage'])->name('account.reactivated.page');

Route::group(['prefix' => '/categories'], function () {
    Route::get('/', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/{slug}', [CategoryController::class, 'show'])->name('categories.show');
});

//GUEST OFFER
Route::get('/offering-categories', [CategoryController::class, 'offeringIndex'])->name('offering_categories');
Route::get('/demand-categories', [CategoryController::class, 'demandIndex'])->name('demand_categories');

Route::group(['prefix' => '/offerings'], function () {
    Route::get('/create/{categorySlug}', [OfferingController::class, 'create'])->name('offerings.create');
    Route::post('/', [OfferingController::class, 'store'])->name('offerings.store');
});

Route::group(['prefix' => '/temp-offers'], function () {
    Route::get('/', [OfferingController::class, 'tempIndex'])->name('offering.temp.index');
    Route::post('/', [OfferingController::class, 'storeFromTemp'])->name('offerings.store.from-temp');
    Route::delete('/{id}', [OfferingController::class, 'deleteTemp'])->name('offerings.delete.temp');
});

// GUEST DEMANDS
Route::group(['prefix' => '/demands'], function () {
    Route::get('/create/{categorySlug}', [DemandController::class, 'create'])->name('demands.create');
    Route::post('/', [DemandController::class, 'store'])->name('demand.store');
});

Route::group(['prefix' => '/temp-demands'], function () {
    Route::get('/', [DemandController::class, 'tempIndex'])->name('demand.temp.index');
    Route::post('/', [DemandController::class, 'storeFromTemp'])->name('demand.store.from-temp');
    Route::delete('/{id}', [DemandController::class, 'deleteTemp'])->name('demand.delete.temp');
});

Route::middleware('auth')->group(function () {
    Route::group(['prefix' => '/user'], function () {
        Route::get('/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::patch('/update', [UserController::class, 'update'])->name('user.update');
    });

    //pages
    Route::get('/dashboard', [PagesController::class, 'showDashboard'])->name('pages.dashboard');

    Route::group(['prefix' => '/profile'], function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    //users
    Route::group(['prefix' => '/users'], function () {
        Route::post('/upload-profile-image', [UserController::class, 'uploadProfileImage'])->name('profile-image.store');
        Route::post('/toggle-role', [UserController::class, 'toggleRole'])->name('user.toggle-role');
        Route::patch('/{id}', [UserController::class, 'toggleActive'])->name('user.toggle.activate');
    });

    Route::group(['prefix' => '/roles'], function () {
        Route::get('/choose/{userId}', [SocialLoginController::class, 'chooseRole'])->name('choose.role');
        Route::post('/store', [SocialLoginController::class, 'storeRole'])->name('store.role');
    });

    Route::post('pending-subcategories', [PendingSubcategoryController::class, 'store'])->name('pending-subcategory.store');

    Route::get('leads', [LeadController::class, 'index'])->name('leads.index');

    Route::group(['prefix' => '/demands'], function () {
        Route::get('/', [DemandController::class, 'index'])->name('demands.index');
        Route::patch('/{id}', [DemandController::class, 'update'])->name('demand.update');
        Route::delete('/{id}', [DemandController::class, 'delete'])->name('demand.delete');
    });

    Route::group(['prefix' => '/offerings'], function () {
        Route::get('/', [OfferingController::class, 'index'])->name('offerings.index');
        Route::delete('/{id}', [OfferingController::class, 'delete'])->name('offering.delete');
    });

    //companies
    Route::group(['prefix' => '/companies'], function () {
        Route::get('/', [CompanyController::class, 'index'])->name('companies');
        Route::get('/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/', [CompanyController::class, 'store'])->name('company.store');
        Route::get('/{id}', [CompanyController::class, 'show'])->name('company.show');
        Route::get('/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::patch('/update', [CompanyController::class, 'update'])->name('company.update');

        Route::post('/upload-logo-image', [CompanyController::class, 'uploadLogo'])->name('logo-image.store');
    });

    Route::get('/credits-checkout-45', [CheckoutController::class, 'showCreditsCheckout45'])->name('credits.checkout-45');
    Route::get('/credits-checkout-80', [CheckoutController::class, 'showCreditsCheckout80'])->name('credits.checkout-80');
    Route::get('/credits-checkout-350', [CheckoutController::class, 'showCreditsCheckout350'])->name('credits.checkout-350');
    Route::get('/lead-checkout/{leadId}', [CheckoutController::class, 'showLeadCheckout'])->name('lead.checkout');

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');

    Route::post('/pay-with-credits', [CreditController::class, 'pay'])->name('pay_with_credits');

    Route::post('/process-pay-per-lead', [PaymentController::class, 'payForLead'])->name('process-payment');
    Route::post('/process-payment', [PaymentController::class, 'payForCredits'])->name('process-credits-payment');
    Route::get('/fail', [PaymentController::class, 'showPaymentFailedPage'])->name('process-payment.fail');

    //purchases
    Route::group(['prefix' => '/purchases'], function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/payment/complete', [PaymentController::class, 'finishLeadPayment'])->name('payment.complete');
    });

    Route::get('/credits/complete/{price}', [PaymentController::class, 'finishCreditPayment'])->name('credits.complete');

    Route::group(['prefix' => '/search'], function () {
        Route::get('/results', [SearchController::class, 'showResults'])->name('search.results');
        Route::post('/', [SearchController::class, 'globalSearch'])->name('search.global');
    });

    //ADMIN
    Route::group(['prefix' => '/users'],
        function () {
            Route::get('/suppliers', [UserController::class, 'listSuppliers'])->name('admin.users.suppliers');
            Route::get('/clients', [UserController::class, 'listClients'])->name('admin.users.clients');
            Route::delete('/{id}', [UserController::class, 'delete'])->name('admin.users.delete');
        }
    );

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
            Route::get('messages', [ContactMessageController::class, 'adminIndex'])->name('contact.messages.admin.index');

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

    Route::get('/generate-image/{text}/{width}/{height}', [ImageController::class, 'generateImage'])->name('generate-image');

    Route::post('/create-customer-portal-session', [PaymentController::class, 'showBillingPortal'])->name('billing.portal.session');

    Route::group(['prefix' => '/settings'], function () {
        Route::get('/', [SettingController::class, 'index'])->name('settings.index');
        Route::patch('/', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/activate-account', [AccountController::class, 'showActivateAccount'])->name('activate.account');
    });
});

Route::group(['prefix' => '/google'], function () {
    Route::get('/redirect', [SocialLoginController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/callback', [SocialLoginController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::fallback(function () {
    return view('errors.not_found');
});

require __DIR__ . '/auth.php';
