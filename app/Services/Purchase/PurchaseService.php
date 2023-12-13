<?php

namespace App\Services\Purchase;

use App\Models\Category;
use App\Models\Company;
use App\Models\Purchase;
use App\Traits\AuthUser;
use Carbon\Carbon;

class PurchaseService implements PurchaseServiceInterface
{
    use AuthUser;

    public function createFromCredit(array $data): void
    {
        $categoriesIds   = json_decode($data['categories_ids'], true);
        $categories      = Category::whereIn('id', $categoriesIds);
        $categoriesNames = implode(', ', $categories->pluck('name')->toArray());

        Purchase::create(
            [
                'company_id'   => $this->authUserCompany()->id,
                'lead'         => Company::find($data['buyer_id'])->name,
                'categories'   => $categoriesNames,
                'sum'          => $data['sum'],
                'unit'         => $data['unit'],
                'purchased_at' => Carbon::now()->format('Y-m-d'),
            ]
        );
    }
}
