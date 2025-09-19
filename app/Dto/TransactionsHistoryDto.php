<?php

namespace App\Dto;

use Carbon\Carbon;

class TransactionsHistoryDto
{
    public function __construct(
        public int    $userId,
        public string $productType,
        public string $paymentType,
        public int    $price,
        public string $currency,
        public Carbon $purchasedAt,
        public ?int   $leadId = null,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'user_id'      => $this->userId,
            'product_type' => $this->productType,
            'payment_type' => $this->paymentType,
            'price'        => $this->price,
            'currency'     => $this->currency,
            'purchased_at' => $this->purchasedAt,
            'lead_id'      => $this->leadId ?? null,
        ];
    }
}
