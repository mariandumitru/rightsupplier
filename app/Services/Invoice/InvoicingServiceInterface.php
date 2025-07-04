<?php

namespace App\Services\Invoice;

use App\Dto\Invoice\ResponseInvoiceDto;
use App\Models\BillingProfile;

interface InvoicingServiceInterface
{
    public function createInvoice(BillingProfile $billingProfile, array $data): ?ResponseInvoiceDto;

//    public function sendToSpv(ResponseInvoiceDto $dto): bool;
}
