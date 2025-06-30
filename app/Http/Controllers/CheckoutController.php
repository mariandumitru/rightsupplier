<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\Demand\DemandServiceInterface;
use App\Services\Lead\LeadsServiceInterface;
use App\Traits\AuthUser;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    use AuthUser;

    public function showCreditsCheckout45(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_45', ['user' => $user]);
    }

    public function showCreditsCheckout80(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_80', ['user' => $user]);
    }

    public function showCreditsCheckout350(): View
    {
        $user = $this->authUser();

        return view('credits.checkout_350', ['user' => $user]);
    }

    public function showLeadCheckout(
        LeadsServiceInterface  $leadsService,
        DemandServiceInterface $demandService,
        int                    $leadId
    ): View
    {
        $lead             = Lead::find($leadId);
        $price            = $leadsService->getPricePerTier(count($lead->demands_ids));
        $demands          = $demandService->getDemands($lead->demands_ids);
        $subCategoriesIds = $demands->pluck('subcategory_id');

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
