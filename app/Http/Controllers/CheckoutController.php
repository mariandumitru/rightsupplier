<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\Credit\CreditServiceInterface;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    use AuthUser;

    public function showCreditsCheckout(Request $request): View
    {
        $user          = $this->authUser();
        $price         = (int) $request->price;
        $creditsAmount = CreditServiceInterface::PRICE_CREDITS_MAP[$price];

        return view(
            'checkout.credits',
            [
                'user'          => $user,
                'price'         => $price,
                'creditsAmount' => $creditsAmount,
            ]
        );
    }

    public function showLeadCheckout(
        LeadsServiceInterface $leadsService,
        Lead                  $lead
    ): View
    {
        $price            = $leadsService->getPricePerTier($lead->demands->count());
        $subCategoriesIds = $lead->subcategories()->pluck('id');

        return view(
            'leads.checkout',
            [
                'user'             => $this->authUser(),
                'lead'             => $lead,
                'price'            => $price,
                'subCategoriesIds' => $subCategoriesIds,
            ]
        );
    }
}
