<?php

namespace App\Services\Lead;

use Illuminate\Support\Collection;

interface LeadsServiceInterface
{
    public const STATUS_LEAD_UNLOCKED = 'unlocked';
    public const STATUS_LEAD_LOCKED = 'locked';
    public const LEAD_STATUSES = [self::STATUS_LEAD_LOCKED, self::STATUS_LEAD_UNLOCKED];

    public function getLeads(array $offeredCategoryIds): Collection;

    public function createOffering(array $validated): void;
}
