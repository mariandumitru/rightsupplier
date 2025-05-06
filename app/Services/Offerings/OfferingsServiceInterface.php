<?php

namespace App\Services\Offerings;

use App\Models\Company;
use App\Models\Offering;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface OfferingsServiceInterface
{
    public const string TEMP_OFFERING_SESSION_KEY = 'temp_offer_uuid';

    public function createOffering(array $validated): void;

    public function createTempOffering(array $validated): void;

    public function createOfferingsFromTemp(int $companyId): void;

    public function delete(Offering $offering): void;

    public function getOfferingsGroupedByCategory(Company $company): LengthAwarePaginator;

    public function getTmpOfferingsGroupedByCategory(): LengthAwarePaginator;

    public function getExistingTempOfferingSubcategoryIds(int $categoryId): array;

    public function getTempOfferingSubcategoryIds(): array;

    public function getTempOfferings(): Collection;
}
