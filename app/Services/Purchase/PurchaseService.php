<?php

namespace App\Services\Purchase;

use App\Enums\Currency;
use App\Enums\PaymentType;
use App\Enums\PurchaseType;
use App\Models\Category;
use App\Models\Company;
use App\Models\Purchase;
use App\Traits\AuthUser;
use Carbon\Carbon;

class PurchaseService implements PurchaseServiceInterface
{
    use AuthUser;

    public function create(array $data): void
    {
        $categoriesIds   = json_decode($data['categories_ids'], true);
        $categories      = Category::whereIn('id', $categoriesIds);
        $categoriesNames = implode(', ', $categories->pluck('name')->toArray());

        Purchase::create(
            [
                'company_id'   => $this->authUserCompany()->id,
                'lead'         => Company::find($data['buyer_id'])->name,
                'categories'   => $categoriesNames,
                'sum'          => $data['sum'] ?? $data['price'],
                'unit'         => $data['unit'],
                'purchased_at' => Carbon::now(),
            ]
        );
    }

    public function createForCreditPack(array $data): void
    {
        $data['purchased_at'] = Carbon::now();
        $data['payment_type'] = PaymentType::Card->value;
        Purchase::create($data);
    }
}
