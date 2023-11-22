<?php

namespace App\Services\Company;

use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Collection;

interface CompanyServiceInterface
{
    public const STAUS_COMING_SOON = 'coming_soon';
    public const STAUS_RECENTLY_OPENED = 'recently_opened';
    public const STAUS_ESTABLISHED = 'established';
    public const ESTABLISHMENT_STATUSES = [
        self::STAUS_COMING_SOON,
        self::STAUS_RECENTLY_OPENED,
        self::STAUS_ESTABLISHED,
    ];

    public const ESTABLISHMENT_STATUSES_LABELS_MAP = [
        self::STAUS_COMING_SOON => 'Coming soon',
        self::STAUS_RECENTLY_OPENED => 'Recently opened',
        self::STAUS_ESTABLISHED => 'Established',
    ];

    public function create(array $validated): Company;

    public function update(array $validated): void;
}
