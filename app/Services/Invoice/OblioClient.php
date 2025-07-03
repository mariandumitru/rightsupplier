<?php

namespace App\Services\Invoice;

use App\Dto\Invoice\RequestInvoiceDto;
use App\Dto\Invoice\OblioAuthTokenDto;
use App\Dto\Invoice\Partials\CollectInvoiceDto;
use App\Dto\Invoice\Partials\ProductDto;
use App\Dto\Invoice\Partials\SupplierDto;
use App\Dto\Invoice\ResponseInvoiceDto;
use App\Enums\Product;
use App\Models\AdminInvoice;
use App\Models\BillingProfile;
use App\Services\Verification\CompanyVerificationServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OblioClient implements InvoicingServiceInterface
{
    private ?OblioAuthTokenDto $token = null;

    public function __construct(private CompanyVerificationServiceInterface $verificationService)
    {
        $this->token = $this->buildAuthToken();
    }

    public function createInvoice(BillingProfile $billingProfile, string $productType): ?ResponseInvoiceDto
    {
        try {
            if (is_null($this->token)) {
                Log::error('OblioClient Error: Token is null. Cannot create invoice.');

                return null;
            }

            $token = $this->token->getAccessToken();

            $cui = $billingProfile->vat_number;

            if (str_starts_with($cui, 'RO')) {
                $cui = substr($cui, 2);
            }

            $billingDetailsDto = $this->verificationService->getPublicDetailsFromAnaf($billingProfile);
            $supplierDto       = new SupplierDto($billingDetailsDto);

            $lastAdminInvoice = AdminInvoice::latest()->first();
            $newNumber        = $lastAdminInvoice->number + 1;
            $collectDto       = new CollectInvoiceDto($newNumber);

            $productData = Product::getProductDetails($productType);

            if (!in_array($productData['name'], Product::allValues())) {
                Log::error('OblioClient Error: Invalid product type provided.');

                return new ResponseInvoiceDto(
                    [
                        'status'        => 400,
                        'statusMessage' => 'ERROR: Invalid product type',
                    ]
                );
            }
            $productDto = new ProductDto($productData);
            $products   = [$productDto->toArray()];

            $dto           = new RequestInvoiceDto();
            $dto->cif      = env('RS_CUI');
            $dto->products = $products;
            $dto->collect  = $collectDto->toArray();
            $dto->client   = $supplierDto->toArray();

            $payload = $dto->toArray();

            $url = sprintf('%s/docs/invoice', config('oblio.base_url'));

            $response     = Http::withToken($token)->post($url, $payload);
            $responseBody = json_decode($response->body(), true);


            if ($responseBody['status'] !== 200) {

                Log::error('OblioClient Error when creating invoice: ' . $responseBody['statusMessage']);

                return new ResponseInvoiceDto(
                    [
                        'status'        => $responseBody['status'],
                        'statusMessage' => 'ERROR: ' . $responseBody['statusMessage'],
                    ]
                );
            }

            $responseInvoiceDto      = new ResponseInvoiceDto($responseBody);
            $responseInvoiceDto->cif = (int) $cui;

            $lastAdminInvoice->number = $newNumber;
            $lastAdminInvoice->save();

            $sendToSpvStatus = $this->sendToSpv($responseInvoiceDto);

            if ($sendToSpvStatus === false) {
                return new ResponseInvoiceDto(
                    [
                        'status'        => 500,
                        'statusMessage' => 'ERROR: Failed to send invoice to SPV',
                    ]
                );
            }

            //NotifyAdmins::dispatch('new invoice created and sent to SPV');

            return $responseInvoiceDto;
        } catch (\Throwable $e) {
            Log::error('OblioClient Error when creating invoice: ' . $e->getMessage());

            return new ResponseInvoiceDto(
                [
                    'status'        => $e->getCode(),
                    'statusMessage' => 'ERROR: Failed to create invoice',
                ]
            );
        }
    }

    public function sendToSpv(ResponseInvoiceDto $dto): bool
    {
        $token = $this->token->getAccessToken();
        $url   = sprintf('%s/docs/invoice', config('oblio.base_url'));

        $payload = [
            'seriesName' => $dto->seriesName,
            'number'     => $dto->number,
            'cif'        => $dto->cif,
        ];

        try {
            $response = Http::withToken($token)->post($url, $payload);
        } catch (\Exception $e) {
            Log::error('OblioClient Error sending invoice to SPV: ' . $e->getMessage());
        }

        $responseBody = json_decode($response->body(), true);

        if ($responseBody['status'] !== 200) {
            Log::error('OblioClient Error when sending to SPV: ' . $responseBody['statusMessage']);

            return false;
        }

        return true;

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
            $response = Http::post($url, ['client_id' => $clientId, 'client_secret' => $secret]);
        } catch (\Exception $e) {
            Log::error('OblioClient Error when generating token: ' . $e->getMessage());

            return null;
        }

        $data = json_decode($response->body(), true);

        if (!empty($data['error'])) {
            Log::error(sprintf('OblioClient Error: %s', $data['error_description']));

            return null;
        }

        return new OblioAuthTokenDto(
            $data["access_token"],
            (int) $data["expires_in"],
            $data["token_type"],
            $data["scope"],
            (int) $data["request_time"],
        );
    }
}
