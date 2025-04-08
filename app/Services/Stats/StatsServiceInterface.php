<?php

namespace App\Services\Stats;

use Illuminate\Support\Collection;

interface StatsServiceInterface
{
    public function getStatsForAdmin(): array;

    public function getSuppliersWithoutOffers(): Collection;

    public function getSuppliersWithoutLeads(): Collection;

    public function getBuyersWithoutDemands(): Collection;
}
