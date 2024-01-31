<?php

namespace App\Services\Offerings;

use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;

interface OfferingsServiceInterface
{
    public function createOffering(LeadsServiceInterface $leadsService, array $validated): void;

    public function delete(LeadsServiceInterface $leadsService, Offering $offering): void;
}
