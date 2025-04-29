<?php

namespace App\Services\Demand;

use App\Models\Company;
use App\Models\Demand;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface DemandServiceInterface
{
    public const string TEMP_DEMAND_SESSION_KEY = 'temp_demand_uuid';

    public const string URGENT       = 'urgent';
    public const string LOW_PRIORITY = 'low_priority';
    public const array  URGENCIES    = [
        self::URGENT,
        self::LOW_PRIORITY,
    ];

    public const string ORDER_FREQUENCY_ONE_TIME_ONLY = 'one_time_only';
    public const string ORDER_FREQUENCY_DAILY         = 'daily';
    public const string ORDER_FREQUENCY_WEEKLY        = 'weekly';
    public const string ORDER_FREQUENCY_TWICE_A_MONTH = 'twice_a_month';
    public const string ORDER_FREQUENCY_MONTHLY       = 'monthly';
    public const array  ORDER_FREQUENCIES             = [
        self::ORDER_FREQUENCY_ONE_TIME_ONLY,
        self::ORDER_FREQUENCY_DAILY,
        self::ORDER_FREQUENCY_WEEKLY,
        self::ORDER_FREQUENCY_TWICE_A_MONTH,
        self::ORDER_FREQUENCY_MONTHLY,
    ];

    public function createDemand(array $validated): Demand;

    public function createDemandsFromTemp(int $companyId): void;

    public function getDemandsGroupedByCategory(Company $company): LengthAwarePaginator;

    public function getTmpDemandsGroupedByCategory(): LengthAwarePaginator;

    public function getDemands(array $demandsIds): Collection;

    public function getExistingTempSubcategoryIds(int $categoryId): array;

    public function createTempDemand(array $validated): void;

    public function hasTempDemands(): bool;

    public function getTempDemands(): Collection;

    public function getTempDemandsCount(): int;

    public function delete(): void;
}
