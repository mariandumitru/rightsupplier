<?php

namespace App\Services\Invoice;

use App\Dto\Invoice\CreateInvoiceDto;
use App\Dto\Invoice\OblioAuthTokenDto;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OblioClient implements InvoicingServiceInterface
{
    private ?OblioAuthTokenDto $token = null;

    public function __construct()
    {
        $this->token = $this->buildAuthToken();
    }

    public function createInvoice()
    {
        $url      = sprintf('%s/docs/invoice', config('oblio.base_url'));
        $token    = $this->token->getAccessToken();
        $dto      = new CreateInvoiceDto();
        $dto->cif = 'B12345678';
        $body     = $dto->toArray();

        $response = Http::withToken($token)->post($url, $body);
    }

    private function buildAuthToken(): ?OblioAuthTokenDto
    {
        if (!is_null($this->token) && !$this->token->isExpired()) {
            return $this->token;
        }

        $baseUrl  = config('oblio.base_url');
        $url      = sprintf('%s/authorize/token', $baseUrl);
        $clientId = config('oblio.client_id');
        $secret   = config('oblio.secret');

        try {
            $response = Http::post($url, ['client_id' => $clientId, 'secret' => $secret]);
            $data     = json_decode($response->body(), true);

            return new OblioAuthTokenDto(
                $data["access_token"],
                (int) $data["expires_in"],
                $data["token_type"],
                $data["scope"],
                (int) $data["request_time"],
            );
        } catch (\Exception $e) {
            Log::error('OblioClient Error when generating token: ' . $e->getMessage());

            return null;
        }
    }

}
