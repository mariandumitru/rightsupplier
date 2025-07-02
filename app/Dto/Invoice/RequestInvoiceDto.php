<?php

namespace App\Dto\Invoice;

use Carbon\Carbon;

class RequestInvoiceDto
{
    public array  $client;
    public array  $collect; //required
    public array  $products;
    public string $cif; //required
    public string $seriesName; //required

    public function toArray(): array
    {
        return [
            'cif'         => $this->cif,
            'client'      => $this->client,
            'issueDate'   => Carbon::today()->format('Y-m-d'),
            'dueDate'     => Carbon::today()->format('Y-m-d'),
            'seriesName'  => 'RS',
            'language'    => 'RO',
            'precision'   => 2,
            'currency'    => 'EUR',
            'collect'     => $this->collect,
            'products'    => $this->products,
            'workStation' => 'Sediu',
        ];
    }
}
