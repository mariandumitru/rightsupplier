<?php

namespace App\Services\Lead;

use App\Enums\Product;
use App\Models\Company;
use App\Models\Demand;
use App\Models\Lead;
use App\Models\Offering;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface LeadsServiceInterface
{
    public const STATUS_LEAD_UNLOCKED = 'unlocked';
    public const STATUS_LEAD_LOCKED   = 'locked';

    public const MAX_COMPANIES_LIMIT = 500;

    public const int LEAD_1_3     = 10;
    public const int LEAD_4_6     = 18;
    public const int LEAD_7_10    = 25;
    public const int LEAD_OVER_10 = 30;


    public const array PRICE_NAME_MAP = [
        self::LEAD_1_3     => Product::LEAD_1_3->value,
        self::LEAD_4_6     => Product::Lead_4_6->value,
        self::LEAD_7_10    => Product::Lead_7_10->value,
        self::LEAD_OVER_10 => Product::Lead_OVER_10->value,
    ];


    public function create(Demand $demand, int $supplierId): Lead;

    public function bulkCreateFromDemand(Demand $demand): void;

    public function bulkCreateFromOffering(Offering $offering): void;

    public function getLeadsByStatus(Company $company, string $status): LengthAwarePaginator;

    public function updateStatus(int $leadId): void;

    public function deleteDemandFromLeads(int $demandId): void;

    public function getPricePerTier(int $categoriesCount): int;

    public function checkIfTempOfferingCouldHaveLeads(Collection $tempOfferings): bool;

    public function getPurchasedLeadType(int $amount): string;
}
