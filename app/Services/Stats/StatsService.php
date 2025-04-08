<?php

namespace App\Services\Stats;

use App\Models\Company;
use App\Models\Demand;
use App\Models\Offering;
use App\Models\User;
use Illuminate\Support\Collection;

class StatsService implements StatsServiceInterface
{
    public function getStatsForAdmin(): array
    {
        $suppliersWithoutOffers = $this->getSuppliersWithoutOffers()->count();

        $clientsWithoutDemands = $this->getBuyersWithoutDemands()->count();

        $suppliersWithoutLeads = $this->getSuppliersWithoutLeads()->count();

        $suppliersWithOffers = $this->getSuppliersWithOffers()->count();

        $suppliersWithLeads = $this->getSuppliersWithLeads()->count();

        $clientsWithDemands = $this->getBuyersWithDemands()->count();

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

    public function getSuppliersWithoutOffers(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->doesntHave('offerings')->get();
    }

    public function getSuppliersWithoutLeads(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->doesntHave('leads')->get();
    }

    public function getBuyersWithoutDemands(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('buyer');
        })->doesntHave('demands')->get();
    }

    public function getSuppliersWithOffers(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->whereHas('offerings')->get();
    }

    public function getSuppliersWithLeads(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('seller');
        })->whereHas('leads')->get();
    }

    public function getBuyersWithDemands(): Collection
    {
        return Company::whereHas('user', function ($query) {
            $query->role('buyer');
        })->whereHas('demands')->get();
    }
}
