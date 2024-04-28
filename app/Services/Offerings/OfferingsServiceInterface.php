<?php

namespace App\Services\Offerings;

use App\Models\Offering;
use App\Services\Lead\LeadsServiceInterface;
use Illuminate\Support\Collection;

interface OfferingsServiceInterface
{
    public function createOffering(array $validated): void;

    public function delete(Offering $offering): void;

    public function getOfferingsGroupedByCategory(): Collection;
}
