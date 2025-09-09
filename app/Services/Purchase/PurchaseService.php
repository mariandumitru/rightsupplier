<?php

namespace App\Services\Purchase;

use App\Enums\Currency;
use App\Enums\PaymentType;
use App\Enums\PurchaseType;
use App\Models\Purchase;
use App\Traits\AuthUser;
use Carbon\Carbon;

class PurchaseService implements PurchaseServiceInterface
{
    use AuthUser;

    public function createForLead(array $data, ?string $paymentType = null): void
    {
        $data['purchased_at'] = Carbon::now();
        $data['company_id']   = $this->authUserCompany()->id;
        $data['type']         = PurchaseType::Lead->value;
        $data['payment_type'] = $paymentType ?? PaymentType::Card->value;
        $data['currency']     = Currency::Eur->value;

        Purchase::create($data);
    }

    public function createForCreditPack(array $data): void
    {
        $data['purchased_at'] = Carbon::now();
        $data['payment_type'] = PaymentType::Card->value;
        $data['company_id']   = $this->authUserCompany()->id;
        $data['type']         = PurchaseType::CreditPack->value;
        $data['currency']     = Currency::Eur->value;

        Purchase::create($data);
    }
}
