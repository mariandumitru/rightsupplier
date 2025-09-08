<?php

namespace App\Services\Purchase;

use App\Models\Purchase;
use App\Traits\AuthUser;
use Carbon\Carbon;

class PurchaseService implements PurchaseServiceInterface
{
    use AuthUser;

    public function create(array $data): void
    {
        Purchase::create(
            [
                'company_id'   => $this->authUserCompany()->id,
                'lead_id'      => $data['lead_id'],
                'type'         => $data['type'] ?? 'lead',
                'payment_type' => $data['payment_type'],
                'currency'     => $data['currency'] ?? 'eur',
                'price'        => $data['sum'] ?? $data['price'],
                'purchased_at' => Carbon::now(),
            ]
        );
    }
}
