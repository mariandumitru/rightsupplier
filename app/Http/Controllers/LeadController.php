<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Traits\AuthUser;
use Illuminate\View\View;

class LeadController extends Controller
{
    use AuthUser;

    public function index(): View
    {
        $company = $this->authUserCompany();
        $leads   = $company->leads;

        $categoriesGroupedByCompany = $leads->groupBy(function ($lead) {
            return $lead->demand->buyer->id;
        })->map(function ($groupedLeads, $buyerId) {
            return [
                'buyer' => Company::find($buyerId),
                'categories' => $groupedLeads->pluck('demand.category')->unique('id'),
            ];
        });

        return view('leads.index', ['companiesWithCategories' => $categoriesGroupedByCompany]);
    }
}
