<?php

namespace App\Services\Company;

use App\Models\Company;

interface CompanyServiceInterface
{
    public const STATUS_COMING_SOON     = 'coming_soon';
    public const STATUS_RECENTLY_OPENED = 'recently_opened';
    public const STATUS_ESTABLISHED     = 'established';
    public const ESTABLISHMENT_STATUSES = [
        self::STATUS_COMING_SOON,
        self::STATUS_RECENTLY_OPENED,
        self::STATUS_ESTABLISHED,
    ];

    public const ESTABLISHMENT_STATUSES_LABELS_MAP = [
        self::STATUS_COMING_SOON     => 'Coming soon',
        self::STATUS_RECENTLY_OPENED => 'Recently opened',
        self::STATUS_ESTABLISHED     => 'Established',
    ];

    public const SIGNUP_BONUS_CREDITS = 100;

    public function create(array $validated): Company;

    public function update(array $validated): void;
}
