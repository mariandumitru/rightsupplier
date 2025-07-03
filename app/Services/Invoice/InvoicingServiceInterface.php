<?php

namespace App\Services\Invoice;

use App\Dto\Invoice\ResponseInvoiceDto;

interface InvoicingServiceInterface
{
    public function createInvoice(string $registrationNumber, string $productType): ?ResponseInvoiceDto;

    public function sendToSpv(ResponseInvoiceDto $dto): bool;
}
