<?php

namespace App\Dto\Invoice;

class ResponseInvoiceDto
{
    public int     $status        = 0;
    public string  $statusMessage = '';
    public ?string $seriesName    = null;
    public ?string $number        = null;
    public ?string $link          = null;
    public int     $cif           = 0;
    public ?string $einvoice      = null;

    public function __construct(private array $data)
    {
        $this->status        = $this->data['status'] ?? 0;
        $this->statusMessage = $this->data['statusMessage'] ?? '';
        $this->seriesName    = $this->data['data']['seriesName'] ?? '';
        $this->number        = $this->data['data']['number'] ?? '';
        $this->link          = $this->data['data']['link'] ?? '';
        $this->cif           = $this->data['cif'];
        $this->einvoice      = $this->data['data']['einvoice'] ?? null;
    }
}
