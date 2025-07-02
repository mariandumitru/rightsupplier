<?php

namespace App\Dto\Invoice\Partials;

class CollectInvoiceDto
{
    public string $type;
    public string $documentNumber;

    public function __construct(int $lastNumber)
    {
        $this->type           = 'Card';
        $this->documentNumber = sprintf('RS %d', $lastNumber + 1);
    }

    public function toArray(): array
    {
        return [
            'type'           => $this->type,
            'documentNumber' => $this->documentNumber,
        ];
    }
}
