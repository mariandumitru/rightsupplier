<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\Pages\PagesServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class PagesController extends Controller
{
    use AuthUser;

    public function showDashboard(PagesServiceInterface $service): View
    {
        return view('dashboard', $service->getDashboardData());
    }

    public function showHomepage(): View
    {
        $names = implode(",", Category::NAMES);

        $metaDescription = sprintf(
            'Find the best suppliers for %s on RightSupplier. We connect you with top suppliers for your business. Gaseste cei mai buni furnizori pe RightSupplier. Te conectam cu furnizori de top pentru afacerea ta HoReCa.',
            $names
        );

        $metaKeywords = sprintf('%s, suppliers, horeca suppliers, products, furnizori, produse, restaurant, hotel, coffee shop, cafenea', $names);

        $metaTitle = 'RightSupplier Categories';

        return view(
            'pages.home.main',
            [
                'metaDescription' => $metaDescription,
                'metaKeywords'    => $metaKeywords,
                'metaTitle'       => $metaTitle,
            ]
        );
    }

    public function showCredits(): View
    {
        return view('credits.index');
    }

    public function showRegisterError(): View
    {
        return view('errors.register');
    }

    public function showHowItWorks(): View
    {
        return view('pages.how_it_works.index');
    }

    public function showHowItWorksForSuppliers(): View
    {
        return view('pages.how_it_works.suppliers');
    }

    public function showHowItWorksForOwners(): View
    {
        return view('pages.how_it_works.owners');
    }

    public function showLeadCost(): View
    {
        return view('pages.lead_cost');
    }

    public function showAbout(): \Illuminate\Contracts\View\View
    {
        return view('pages.about');
    }

    public function showPolicies(): View
    {
        return view('pages.help.policies');
    }

    public function showAdvertising(): View
    {
        return view('pages.tc_and_policies.advertising.main');
    }

    public function showCookie(): View
    {
        return view('pages.tc_and_policies.cookie');
    }

    public function showBranding(): View
    {
        return view('pages.tc_and_policies.branding');
    }

    public function showGeneralPolicies(): View
    {
        return view('pages.tc_and_policies.general');
    }

    public function showPrivacy(): View
    {
        return view('pages.tc_and_policies.privacy');
    }

    public function showCopyright(): View
    {
        return view('pages.tc_and_policies.copyright');
    }

    public function showTermsAndConditions(): View
    {
        return view('pages.tc_and_policies.terms_conditions');
    }

    public function testPage()
    {
        return view('invoices.index');
    }
}
