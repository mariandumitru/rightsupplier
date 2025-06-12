<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierFromTmpOfferingRequest;
use App\Http\Requests\StoreOfferingRequest;
use App\Jobs\GiveFreeCreditsBonus;
use App\Models\Category;
use App\Models\Company;
use App\Models\Offering;
use App\Models\TempOffering;
use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;
use function Laravel\Prompts\alert;

class OfferingController extends Controller
{
    use AuthUser;

    public function index(OfferingsServiceInterface $service): View
    {
        $company = $this->authUserCompany();

        $groupedOfferings = $service->getOfferingsGroupedByCategory($company);

        return view('offerings.index', ['offerings' => $groupedOfferings]);
    }

    public function show(int $id): View|RedirectResponse
    {
        $offering = Offering::find($id);

        if (is_null($offering)) {
            Log::error(sprintf('There is no category with this id: #%d', $id));

            return redirect()->route('error.generic');
        }

        return view('offerings.show', ['offering' => $offering]);
    }

    public function create(OfferingsServiceInterface $service, string $categorySlug): View
    {
        $category                  = Category::where('slug', $categorySlug)->firstOrFail();
        $company                   = $this->authUserCompany();
        $offeringsSubcategoriesIds = $company?->offerings()->pluck('subcategory_id')->toArray();
        $existingTempOfferings     = $service->getExistingTempOfferingSubcategoryIds($category->id);

        $tempOfferUuid = Session::get(OfferingsServiceInterface::TEMP_OFFERING_SESSION_KEY);

        if (is_null($tempOfferUuid)) {
            $tempOfferUuid = Str::uuid()->toString();
            Session::put(OfferingsServiceInterface::TEMP_OFFERING_SESSION_KEY, $tempOfferUuid);
        }

        return view(
            'offerings.create',
            [
                'offeringsSubcategoriesIds' => $offeringsSubcategoriesIds ?? null,
                'existingTempOfferings'     => $existingTempOfferings ?? null,
                'company'                   => $company ?? null,
                'category'                  => $category,
            ]
        );
    }

    public function store(
        StoreOfferingRequest      $request,
        OfferingsServiceInterface $service,
        CampaignServiceInterface  $campaignService,
    ): RedirectResponse
    {
        $validated = $request->validated();
        $company   = $this->authUserCompany();

        try {
            if (Auth::guest()) {
                $service->createTempOffering($validated);

                return redirect()->route('offering_categories');
            }

            $service->createOffering($validated);

            if (isset($validated['keyword'])) {
                return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $company]);
            }

            if (!$campaignService->wasCampaignBonusAwarded($this->authUser(), CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_SLUG)) {
                GiveFreeCreditsBonus::dispatch($company);
            }


            return redirect()->route('offering_categories');
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create offering: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }
    }

    public function delete(OfferingsServiceInterface $service, int $id): RedirectResponse
    {
        try {
            $offering = Offering::find($id);
            $service->delete($offering);

            return redirect()->route('offerings.index');
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to delete offering: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }
    }


    //TEMP


    /**
     * list temporary stored offerings of an unauthenticated user
     * useful when allowing unauthenticated users to add offers in teh first place,
     * and just after that redirect to create account
     */
    public function tempIndex(OfferingsServiceInterface $service, LeadsServiceInterface $leadsService): View
    {
        $offerings = $service->getTmpOfferingsGroupedByCategory();

        return view('offerings.temp_index', ['offerings' => $offerings]);
    }

    /**
     * create offerings from the temporary ones stored from the unauthenticated users
     */
    public function storeFromTemp(
        StoreSupplierFromTmpOfferingRequest $request,
        OfferingsServiceInterface           $service,
        UserServiceInterface                $userService,
        CompanyServiceInterface             $companyService,
        CampaignServiceInterface            $campaignService,
    ): RedirectResponse
    {
        $validated = $request->validated();

        try {
            $user    = $userService->createUserFromLandingPage($validated, UserServiceInterface::ROLE_SELLER);
            $company = $companyService->createLite($user, $validated['company_name']);
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create create supplier: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }

        try {
            $service->createOfferingsFromTemp($company->id);
            Auth::login($user);


            if (!$campaignService->wasCampaignBonusAwarded($this->authUser(), CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_SLUG)) {
                GiveFreeCreditsBonus::dispatch($company);
            }

            if ($company->hasLeads()) {
                return redirect()->route('leads.locked.index');
            }

            return redirect()->route('offerings.index');
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create bulk offers from temp: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }
    }

    public function deleteTemp(int $id): RedirectResponse
    {
        $temp = TempOffering::findOrFail($id);
        $temp->delete();

        return redirect()->back();
    }


    /* ADMIN **/

    public function indexPerSeller(OfferingsServiceInterface $service, ?Company $company = null): View
    {
        if (is_null($company)) {
            Log::error(sprintf('There is no company with this id: #%d', $company->id));

            alert('Company not found.')->error();
        }

        $groupedOfferings = $service->getOfferingsGroupedByCategory($company);

        return view('admin.offerings.index', ['company' => $company, 'offerings' => $groupedOfferings]);
    }
}
