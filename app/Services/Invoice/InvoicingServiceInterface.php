<?php

namespace App\Services\Invoice;

use App\Dto\Invoice\ResponseInvoiceDto;
use App\Models\Company;

interface InvoicingServiceInterface
{
    public function createInvoice(string $registrationNumber, string $productType): ResponseInvoiceDto;

    public function sendToSpv(ResponseInvoiceDto $dto): bool;
}
