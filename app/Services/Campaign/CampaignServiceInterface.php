<?php

namespace App\Services\Campaign;

use App\Models\Campaign;
use App\Models\User;

interface CampaignServiceInterface
{
    public const int FIRST_OFFER_FREE_CREDITS_COUNT = 10;
    public const     FIRST_OFFER_FREE_CREDITS_SLUG  = 'first_offer_created_10_credits';

    public function wasCampaignBonusAwarded(User $user, string $campaignSlug): bool;

    public function getCampaignBySlug(string $slug): ?Campaign;

    public function getFirstOfferFreeCreditCampaign(): ?Campaign;
}
