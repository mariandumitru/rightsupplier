<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\Pages\PagesServiceInterface;
use App\Services\SEO\SeoServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PagesController extends Controller
{
    use AuthUser;

    public function showHomepage(SeoServiceInterface $seoService): View
    {
        try {
            $categories = Category::orderBy('position', 'asc')->limit(8)->get();
            $data       = array_merge($seoService->getIndexMetaTags(), ['categories' => $categories]);

            return view('pages.landing.index', $data);
        } catch (\Exception $e) {
            Log::error(sprintf('Could not render home page: %s', $e->getMessage()));

            return view('errors.generic');
        }
    }

    public function showDashboard(PagesServiceInterface $service): View
    {
        try {
            $view    = $service->getDashboardViewNameByUserRole($this->authUser()->getRoleNames()->first());
            $user    = $this->authUser();
            $company = $this->authUserCompany();


            return view($view, [
                'user'    => $user,
                'company' => $company ?? null,
            ]);
        } catch (\Exception $e) {
            Log::error(sprintf('Could not render dashboard: %s', $e->getMessage()));

            return view('errors.generic');
        }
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

    public function showGenericError(): View
    {
        return view('errors.generic');
    }

    public function showLandingPage(SeoServiceInterface $seoService): View
    {
        $categories = Category::orderBy('position', 'asc')->limit(6)->get();
        $data       = array_merge($seoService->getIndexMetaTags(), ['categories' => $categories]);

        return view('pages.landing.index', $data);
    }

    #TEST
    public function testPage(): View
    {
        return view('mail.new_lead');
    }
}
