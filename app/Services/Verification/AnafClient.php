<?php

namespace App\Services\Verification;

use App\Dto\BillingDetailsDto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class AnafClient implements CompanyVerificationServiceInterface
{

    public function getPublicDetails(int $cui): BillingDetailsDto
    {
        $response = Http::withHeader('Content-Type', 'application/json')
                        ->post(
                            url: env('ANAF_API_URL'),
                            data: ['cui' => $cui, 'data' => Carbon::today()->format('Y-m-d')]
                        );

        $anafData = json_decode($response->getBody(), true);

        return new BillingDetailsDto($anafData);
    }
}
