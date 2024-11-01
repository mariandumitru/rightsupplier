<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOfferingFromTmpRequest;
use App\Http\Requests\StoreOfferingRequest;
use App\Jobs\CreateLanguageSetting;
use App\Jobs\DeleteTempOfferings;
use App\Jobs\NotifyAdmins;
use App\Jobs\SendEmail;
use App\Models\Category;
use App\Models\Offering;
use App\Models\TempOffering;
use App\Models\User;
use App\Notifications\Admins\NewUserRegisteredNotification;
use App\Services\Company\CompanyServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Services\Offerings\OfferingsServiceInterface;
use App\Services\User\UserServiceInterface;
use App\Traits\AuthUser;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OfferingController extends Controller
{
    use AuthUser;

    public function index(OfferingsServiceInterface $service): View
    {
        $groupedOfferings = $service->getOfferingsGroupedByCategory();

        return view('offerings.index', ['offerings' => $groupedOfferings]);
    }

    /**
     * @throws Exception
     */
    public function show(int $id): View
    {
        $offering = Offering::find($id);

        if (is_null($offering)) {
            throw new Exception('There is no category with this id');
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

            return redirect()->route('offering_categories');
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create offering: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }
    }

    public function delete(OfferingsServiceInterface $service, int $id): RedirectResponse
    {
        $offering = Offering::find($id);
        $service->delete($offering);

        return redirect()->route('offerings.index');
    }


    //TEMP

    public function tempIndex(
        OfferingsServiceInterface $service,
        LeadsServiceInterface $leadsService,
    ): View
    {
        $tempOfferings = $service->getTempOfferings();
        $tempOfferingsGrouped = $tempOfferings->mapToGroups(function ($offering) {
            $categoryId = $offering->subcategory->category->id;

            return [$categoryId => $offering];
        });

        $couldHaveLeads = $leadsService->couldHaveLeads($tempOfferings);

        return view('offerings.temp_index', ['offerings' => $tempOfferingsGrouped, 'couldHaveLeads' => $couldHaveLeads]);
    }

    public function storeFromTemp(
        StoreOfferingFromTmpRequest $request,
        OfferingsServiceInterface   $service,
        UserServiceInterface        $userService,
        CompanyServiceInterface     $companyService,
    ): RedirectResponse
    {
        try {
            $validated               = $request->validated();
            $validated['first_name'] = $validated['company_name'];
            $validated['last_name']  = $validated['company_name'];
            $validated['role']       = UserServiceInterface::ROLE_SELLER;
            $user                    = $userService->create($validated);
            $language                = App::getLocale();
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create user when store offer temp: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }

        try {
            if ($user instanceof User) {
                Bus::chain(
                    [
                        new NotifyAdmins(new NewUserRegisteredNotification($user)),
                        new SendEmail(
                            recipient: $user->email,
                            params:    ['user' => $user, 'language' => $language],
                            template:  MailServiceInterface::WELCOME_TEMPLATE,
                        ),
                        new CreateLanguageSetting($user, $language),
                    ]
                )->dispatch();
            }

        } catch (\Exception $e) {
            Log::error('ERROR: Unable to notify admins when created user while store offer temp: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }

        try {
            $validated['name'] = $validated['company_name'];
            $company = $companyService->create($validated, $user);
        } catch (\Exception $e) {
            Log::error('ERROR: Unable to create company while store offer temp: ' . $e->getMessage());

            return redirect()->route('error.generic');
        }

        SendEmail::dispatch(
            recipient: $user->email,
            params:    ['user' => $user, 'language' => $user->getLanguage()],
            template:  MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE,
        );

        try {
            $tempSubcategoriesIds = $service->getTempOfferingSubcategoryIds();
            $service->bulkCreateOffering($tempSubcategoriesIds, $company->id);

            DeleteTempOfferings::dispatch();

            Session::remove(OfferingsServiceInterface::TEMP_OFFERING_SESSION_KEY);

            Auth::login($user);

            if ($company->hasLeads()) {
                return redirect()->route('leads.index');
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
}
