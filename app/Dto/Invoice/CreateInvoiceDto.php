<?php

namespace App\Dto\Invoice;

use App\Dto\Invoice\Partials\CollectInvoiceDto;
use App\Dto\Invoice\Partials\SupplierDto;

class CreateInvoiceDto
{
    public string            $cif; //required
    public SupplierDto       $client;
    public string            $issueDate;
    public string            $dueDate;
    public string            $seriesName; //required
    public string            $language;
    public string            $precision;
    public string            $currency;
    public CollectInvoiceDto $collect; //required
    public array             $products;
    public string            $workStation;

    public function toArray(): array
    {
        return [
            'cif'         => $this->cif,
            'client'      => $this->client,
            'issueDate'   => $this->issueDate,
            'dueDate'     => $this->dueDate,
            'seriesName'  => $this->seriesName,
            'language'    => $this->language,
            'precision'   => $this->precision,
            'currency'    => $this->currency,
            'collect'     => $this->collect,
            'products'    => $this->products,
            'workStation' => $this->workStation,
        ];
    }
}
