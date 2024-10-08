<?php

namespace App\Services\Offerings;

use App\Models\Offering;
use Illuminate\Support\Collection;

interface OfferingsServiceInterface
{
    public function createOffering(array $validated): void;

    public function delete(Offering $offering): void;

    public function getOfferingsGroupedByCategory(): Collection;
}
