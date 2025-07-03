<?php

namespace App\Dto\Invoice\Partials;

class CollectInvoiceDto
{
    public string $type;
    public string $documentNumber;

    public function __construct(int $newNumber)
    {
        $this->type           = 'Card';
        $this->documentNumber = sprintf('RS %d', $newNumber);
    }

    public function toArray(): array
    {
        return [
            'type'           => $this->type,
            'documentNumber' => $this->documentNumber,
        ];
    }
}
