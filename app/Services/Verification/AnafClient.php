<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;
use App\Models\BillingProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnafClient implements CompanyVerificationServiceInterface
{

    public function getPublicDetailsByBillingProfile(BillingProfile $billingProfile): ?BillingDetailsDto
    {
        try {
            $cui = $billingProfile->vat_number;

            if (str_starts_with($cui, 'RO')) {
                $cui = substr($cui, 2);
            }

            $payload  = [['cui' => $cui, 'data' => Carbon::today()->format('Y-m-d')]];
            $url      = sprintf('%s//PlatitorTvaRest/v9/tva', config('anaf.base_url'));
            $response = Http::acceptJson()->post($url, $payload);
        } catch (\Exception $e) {
            Log::error('AnafClient Error: ' . $e->getMessage(), ['cui' => $cui]);

        }

        $responseBody = json_decode($response->getBody(), true);
        $anafData     = $responseBody['found'][0];

        if (!empty($responseBody['error'])) {
            Log::error('AnafClient Error: ' . $responseBody['error'], ['cui' => $cui]);
        }

        $user    = $billingProfile->user;
        $company = $user->company;
        $dto     = $this->buildBillingDetailsDto($billingProfile, $anafData);

        if (!empty($dto->cui)) {
            $dto->cui = $cui;
        }

        if (!empty($dto->company_name)) {
            $dto->company_name = $company->name;
        }

        $billingProfile->registration_number = $dto->reg_com;
        $billingProfile->save();

        if (!empty($dto->phone)) {
            $company->phone = $dto->phone;
            $company->save();
        }

        return $dto;
    }

    /**
     * @param string|int $cui
     */
    public function buildBillingProfileFromAnafData(User $user, $cui): BillingProfile
    {
        try {
            $anafData = $this->getAnafData($user, $cui);
        } catch (\Exception $e) {
            Log::error('AnafClient Error: ' . $e->getMessage(), ['cui' => $cui]);
        }
        $company        = $user->company;
        $billingProfile = BillingProfile::create($anafData);

        if (!empty($billingProfile['phone'])) {
            $company->phone = $billingProfile['phone'];
            $company->save();
        }

        return $billingProfile;
    }

    /**
     * @param string|int $cui
     */
    public function getAnafData(User $user, $cui): array
    {
        try {
            if (str_starts_with($cui, 'RO')) {
                $cui = substr($cui, 2);
            }

            $payload  = [['cui' => $cui, 'data' => Carbon::today()->format('Y-m-d')]];
            $url      = sprintf('%s//PlatitorTvaRest/v9/tva', config('anaf.base_url'));
            $response = Http::acceptJson()->post($url, $payload);
        } catch (\Exception $e) {
            throw new $e('AnafClient Error: ' . $e->getMessage());
        }

        $responseBody = json_decode($response->getBody(), true);
        $anafData     = $responseBody['found'][0];

        if (!empty($responseBody['error'])) {
            throw new \Exception('AnafClient Error: ' . $responseBody['error'], 500);
        }

        $generalData = $anafData['date_generale'];
        $vatData     = $anafData['inregistrare_scop_Tva'];
        $addressData = $anafData['adresa_sediu_social'];

        return [
            'user_id'              => $user->id,
            'entity_type'          => 'company',
            'vat_number'           => $generalData['cui'],
            'company_name'         => $generalData["denumire"],
            'full_address'         => $generalData["adresa"],
            'phone'                => $generalData["telefon"] ?? $user->company->phone ?? '',
            'post_code'            => $generalData["codPostal"],
            'registration_number'  => $generalData["nrRegCom"],
            'caen'                 => $generalData["cod_CAEN"],
            'iban'                 => $billingProfile->iban ?? $generalData["iban"],
            'email'                => $user->email,
            'legal_representative' => $billingProfile->legal_representative ?? $user->getFullName(),
            'vat_payer'            => (bool) $vatData['scpTVA'],
            'address'              => sprintf('%s, %s', $addressData["sdenumire_Strada"] ?? '', $addressData["snumar_Strada"] ?? ''),
            'state'                => $addressData["sdenumire_Judet"],
            'city'                 => $addressData["sdenumire_Localitate"],
            'country'              => 'Romania',
        ];
    }

    private function buildBillingDetailsDto(BillingProfile $billingProfile, array $anafData): BillingDetailsDto
    {
        $user        = $billingProfile->user;
        $generalData = $anafData['date_generale'];
        $vatData     = $anafData['inregistrare_scop_Tva'];
        $addressData = $anafData['adresa_sediu_social'];

        $data = [
            "cui"          => $generalData['cui'],
            "company_name" => $generalData["denumire"],
            "full_address" => $generalData["adresa"],
            "phone"        => $generalData["telefon"],
            "post_code"    => $generalData["codPostal"],
            "reg_com"      => $generalData["nrRegCom"],
            "caen"         => $generalData["cod_CAEN"],
            "iban"         => $billingProfile->iban ?? $generalData["iban"],
            "email"        => $user->email,
            "contact"      => $billingProfile->legal_representative ?? $user->getFullName(),
            "vatPayer"     => $vatData['scpTVA'],
            "address"      => sprintf('%s, %s', $addressData["sdenumire_Strada"] ?? '', $addressData["snumar_Strada"] ?? ''),
            "state"        => $addressData["sdenumire_Judet"],
            "city"         => $addressData["sdenumire_Localitate"],
            "country"      => 'Romania',
        ];

        return new BillingDetailsDto($data);
    }
}
