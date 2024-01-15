<?php

namespace App\Services\Company;

use App\Models\Company;

interface CompanyServiceInterface
{
    public const STATUS_NEW_OPENING     = 'new_opening';
    public const STATUS_RECENTLY_OPENED = 'recently_opened';
    public const STATUS_ESTABLISHED     = 'established';
    public const ESTABLISHMENT_STATUSES = [
        self::STATUS_NEW_OPENING,
        self::STATUS_RECENTLY_OPENED,
        self::STATUS_ESTABLISHED,
    ];

    public const ESTABLISHMENT_STATUSES_LABELS_MAP = [
        self::STATUS_NEW_OPENING     => 'New opening',
        self::STATUS_RECENTLY_OPENED => 'Recently opened',
        self::STATUS_ESTABLISHED     => 'Established',
    ];

    public const SIGNUP_BONUS_CREDITS = 100;

    public function create(array $validated): Company;

    public function update(array $validated): void;
}
