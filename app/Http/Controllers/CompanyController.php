<?php

namespace App\Http\Controllers;

use App\Helpers\CompanyNameExtractor;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Jobs\NotifyUser;
use App\Jobs\SendEmail;
use App\Models\Company;
use App\Models\Country;
use App\Notifications\SendSignupBonusReceivedNotification;
use App\Services\Address\AddressServiceInterface;
use App\Services\Company\CompanyServiceInterface;
use App\Services\File\FileServiceInterface;
use App\Services\Mail\MailServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CompanyController extends Controller
{
    use AuthUser;

    public function show(int $id): View
    {
        $company = Company::findOrFail($id);

        return view('companies.show', ['company' => $company]);
    }

    public function create(): View
    {
        try {
            $user          = $this->authUser();
            $nameFromEmail = CompanyNameExtractor::getCompanyName($user->email);
            $countries     = Country::all();
            $firstCountry  = Country::where('iso2', 'RO')->first();

            return view(
                'companies.forms.create',
                [
                    'user'          => $user,
                    'nameFromEmail' => $nameFromEmail,
                    'countries'     => $countries,
                    'firstCountry'  => $firstCountry,
                ]
            );
        } catch (\Exception $e) {
            Log::error(sprintf('Could not  access "create company view". Error: %s', $e->getMessage()));

            return view('errors.generic');
        }

    }

    public function store(
        StoreCompanyRequest     $request,
        CompanyServiceInterface $companyService,
        AddressServiceInterface $addressService
    ): RedirectResponse
    {
        try {
            $user      = $this->authUser();
            $validated = $request->validated();
            $company   = $companyService->create($validated);
            $addressService->create($validated, $company->id);

            if ($user->isSupplier()) {
                SendEmail::dispatch(
                    recipient: $user->email,
                    params:    ['user' => $user, 'language' => $user->getLanguage()],
                    template:  MailServiceInterface::COMPANY_DETAILS_BONUS_TEMPLATE,
                );
            }

            return redirect()->route('pages.dashboard');
        } catch (\Exception $e) {
            Log::error(sprintf('Could not store company. Error: %s', $e->getMessage()));

            return redirect()->route('error.generic');
        }
    }

    public function edit(int $id): View
    {
        $company   = Company::findOrFail($id);
        $countries = Country::all();

        return view(
            'companies.forms.edit',
            [
                'company'   => $company,
                'countries' => $countries,
            ]
        );
    }

    public function update(
        UpdateCompanyRequest    $request,
        CompanyServiceInterface $companyService
    ): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $companyService->update($validated);

            return redirect()->route('pages.dashboard');
        } catch (\Exception $e) {
            [$field, $message] = explode('|', $e->getMessage());
            Log::error('Error: Unable to edit company ' . $e->getMessage());

            return redirect()->back()->withErrors([$field => $message])->withInput();
        }
    }

    public function uploadLogo(Request $request, FileServiceInterface $fileService): RedirectResponse
    {
        try {
            $fileService->uploadCompanyLogo($request);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error_message' => $e->getMessage()]);
        }

        return redirect()->back()->with('success', 'Profile image uploaded successfully.');
    }
}
