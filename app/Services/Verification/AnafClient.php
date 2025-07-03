<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AnafClient implements CompanyVerificationServiceInterface
{

    public function getPublicDetailsFromAnaf(int $cui): ?BillingDetailsDto
    {
        try {
            $payload  = [['cui' => $cui, 'data' => Carbon::today()->format('Y-m-d')]];
            $url      = sprintf('%s//PlatitorTvaRest/v9/tva', config('anaf.base_url'));
            $response = Http::acceptJson()->post($url, $payload);
        } catch (\Exception $e) {
            Log::error('AnafClient Error: ' . $e->getMessage(), ['cui' => $cui]);
        }

        $anafData = json_decode($response->getBody(), true);

        if (!empty($anafData['error'])) {
            Log::error('AnafClient Error: ' . $anafData['error'], ['cui' => $cui]);
        }


        $dto = new BillingDetailsDto($anafData);

        if (is_null($dto->cui)) {
            $dto->cui = $cui;
        }

        if (is_null($dto->company_name)) {
            $billingProfile    = BillingDetailsDto::where('registration_number', $cui)->first();
            $companyName       = $billingProfile->user->company->name;
            $dto->company_name = $companyName;
        }

        return $dto;
    }
}
