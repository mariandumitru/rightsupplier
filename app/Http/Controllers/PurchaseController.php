<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseType;
use App\Traits\AuthUser;
use Illuminate\Contracts\View\View;

class PurchaseController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $company = $this->authUserCompany();

        $leadPurchases = $company->purchases()
                                 ->where('type', PurchaseType::Lead->value)
                                 ->with('lead.buyer')
                                 ->latest('purchased_at')
                                 ->get();

        $creditPurchases = $company->purchases()
                                   ->where('type', PurchaseType::CreditPack->value)
                                   ->latest('purchased_at')
                                   ->get();


        return view(
            'purchases.index',
            [
                'leadPurchases' => $leadPurchases,
                'creditPurchases' => $creditPurchases,
            ]
        );
    }
}
