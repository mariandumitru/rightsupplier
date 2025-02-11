<?php

namespace App\Services\Stats;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\User;

class StatsService implements StatsServiceInterface
{
    public function getStatsForAdmin(): array
    {
        $suppliersWithoutOffers = Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->doesntHave('offerings')->count();

        $clientsWithoutDemands = Company::whereHas('user', function ($query) {
            $query->role('buyer');
        })->doesntHave('demands')->count();

        $suppliersWithoutLeads = Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->doesntHave('leads')->count();

        $suppliersWithOffers = Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->whereHas('offerings')->count();

        $clientsWithDemands = Company::whereHas('user', function ($query) {
            $query->role('buyer');
        })->whereHas('demands')->count();

        $suppliersWithLeads = Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->whereHas('leads')->count();

        return [
            'with'    => [
                'suppliersCount'      => ['suppliers', User::role('seller')->count()],
                'clientsCount'        => ['clients', User::role('buyer')->count()],
                'demands'             => ['demands', Demand::all()->count()],
                'offerings'           => ['offerings', Offering::all()->count()],
                'suppliersWithOffers' => ['suppliers with offers', $suppliersWithOffers],
                'clientsWithDemands'  => ['clients with demands', $clientsWithDemands],
                'suppliersWithLeads'  => ['suppliers with leads', $suppliersWithLeads],
            ],
            'without' => [
                'suppliersWithoutCompanyCount' => ['suppliers without company', User::role('seller')->whereNull('company_id')->count()],
                'clientsWithoutCompanyCount'   => ['clients without company', User::role('buyer')->whereNull('company_id')->count()],
                'suppliersWithoutOffers'       => ['suppliers without offers', $suppliersWithoutOffers],
                'clientsWithoutDemands'        => ['clients without demands', $clientsWithoutDemands],
                'suppliersWithoutLeads'        => ['suppliers without leads', $suppliersWithoutLeads],
            ],
        ];
    }
}
