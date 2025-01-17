<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientFromTempDemandsRequest;
use App\Http\Requests\StoreDemandRequest;
use App\Http\Requests\UpdateDemandRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\TempDemand;
use App\Models\TempOffering;
use App\Services\Address\AddressServiceInterface;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DemandController extends Controller
{
    use AuthUser;

    public function index(DemandServiceInterface $service): View
    {
        $demands = $service->getDemandsGroupedByCategory();

        return view(
            'demands.index',
            ['demandsGrouped' => $demands]
        );
    }

    public function create(DemandServiceInterface $service, string $categorySlug): View
    {
        $category                            = Category::where('slug', $categorySlug)->firstOrFail();
        $company                             = $this->authUserCompany();
        $demandsSubcategoriesIds             = $company?->demands()->pluck('subcategory_id')->toArray();
        $existingTempDemandsSubcategoriesIds = $service->getExistingTempSubcategoryIds($category->id);

        $tempDemandUuid = Session::get(DemandServiceInterface::TEMP_DEMAND_SESSION_KEY);

        if (is_null($tempDemandUuid)) {
            $tempDemandUuid = Str::uuid()->toString();
            Session::put(DemandServiceInterface::TEMP_DEMAND_SESSION_KEY, $tempDemandUuid);
        }

        return view(
            'demands.create',
            [
                'demandsSubcategoriesIds'             => $demandsSubcategoriesIds ?? null,
                'existingTempDemandsSubcategoriesIds' => $existingTempDemandsSubcategoriesIds ?? null,
                'company'                             => $company ?? null,
                'category'                            => $category,
            ]
        );
    }

    public function store(
        StoreDemandRequest     $request,
        DemandServiceInterface $service,
        LeadsServiceInterface  $leadsService,
    ): RedirectResponse|View
    {
        $validated = $request->validated();

        if (Auth::guest()) {
            $service->createTempDemand($validated);

            return redirect()->route('demand_categories');
        }

        $service->createDemand($leadsService, $validated);

        if (isset($validated['keyword'])) {
            return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $this->authUserCompany()]);
        }

        $category = Category::findOrFail($validated['category_id']);

        return redirect()->route('demands.create', ['categorySlug' => $category->slug]);
    }

    public function update(UpdateDemandRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();
        $demand    = Demand::find($id);
        $demand->update($validated);

        return redirect()->route('demands.index');
    }

    public function delete(int $id, LeadsServiceInterface $leadsService): RedirectResponse
    {
        /** @var Demand $demand */
        $demand = Demand::find($id);
        $leadsService->deleteDemandFromLeads($demand->id);

        $demand->delete();

        return redirect()->route('demands.index');
    }

    /**
     * list temporary stored offerings of an unauthenticated user
     * useful when allowing unauthenticated users to add offers in teh first place,
     * and just after that redirect to create account
     */
    public function tempIndex(
        DemandServiceInterface $service,
        LeadsServiceInterface  $leadsService,
    ): View
    {
        $tempDemands        = $service->getTempDemands();
        $tempDemandsGrouped = $tempDemands->mapToGroups(function ($demand) {
            $categoryId = $demand->category_id;

            return [$categoryId => $demand];
        });

        $countries     = Country::all();
        $firstCountry  = Country::where('iso2', 'RO')->first();

        return view(
            'demands.temp_index',
            [
                'demands' => $tempDemandsGrouped,
                'countries'     => $countries,
                'firstCountry'  => $firstCountry,
            ]
        );
    }

    public function storeFromTemp(
        StoreClientFromTempDemandsRequest $request,
        DemandServiceInterface            $service,
        UserServiceInterface              $userService,
        CompanyServiceInterface           $companyService,
        AddressServiceInterface           $addressService,
        LeadsServiceInterface             $leadsService
    ): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $user      = $userService->createUserFromLandingPage($validated, UserServiceInterface::ROLE_BUYER);

            Auth::login($user);

            $company   = $companyService->create($validated);
            $addressService->create($validated, $company->id);
            $user->company_id = $company->id;
            $user->save();

            $service->createDemandsFromTemp($leadsService, $validated, $company->id);

            return redirect()->route('demands.index');
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create bulk demands from temp: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }
    }

    public function deleteTemp(int $id): RedirectResponse
    {
        $temp = TempDemand::findOrFail($id);
        $temp->delete();

        return redirect()->back();
    }

//    --------------------------------- ADMIN ------------------------------------------------------------------

    public function indexForAdmin(): View
    {
        $demands = Demand::with('buyer')->get()->groupBy('company_id');

        return view('admin.demands.index', ['demands' => $demands]);
    }

    public function createByAdmin(int $categoryId, int $companyId): View
    {
        try {
            $category                = Category::findOrFail($categoryId);
            $company                 = Company::findOrFail($companyId);
            $demandsSubcategoriesIds = $company->demands()->pluck('subcategory_id')->toArray();

            return view(
                'admin.demands.create',
                [
                    'demandsSubcategoriesIds' => $demandsSubcategoriesIds,
                    'company'                 => $company,
                    'category'                => $category,
                ]
            );
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not render create demand by admin. Got: %s', $e->getMessage()));

            return view('errors.detailed', ['exception' => $e, 'title' => 'Could not render create demand by admin']);
        }
    }

    public function storeByAdmin(
        StoreDemandRequest     $request,
        DemandServiceInterface $service,
        LeadsServiceInterface  $leadsService,
    ): RedirectResponse|View
    {
        try {
            $validated = $request->validated();
            $service->createDemand($leadsService, $validated);

            if (isset($validated['keyword'])) {
                return redirect()->route('search.results', ['keyword' => $validated['keyword'], 'company' => $this->authUserCompany()]);
            }

            return redirect()->route(
                'admin.demands.create',
                [
                    'categoryId' => $validated['category_id'],
                    'companyId'  => $validated['company_id'],
                ]
            );
        } catch (\Exception $e) {
            Log::error(sprintf('ERROR: could not store demand by admin. Got: %s', $e->getMessage()));

            return view('errors.detailed', ['exception' => $e, 'title' => 'Could not demand demand by admin']);
        }
    }
}
