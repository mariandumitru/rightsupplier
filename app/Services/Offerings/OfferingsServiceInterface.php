<?php

namespace App\Services\Offerings;

use App\Services\Lead\LeadsServiceInterface;

interface OfferingsServiceInterface
{
    public function createOffering(LeadsServiceInterface $leadsService, array $validated): void;

    public function delete(LeadsServiceInterface $leadsService, int $subCategoryId): void;
}
