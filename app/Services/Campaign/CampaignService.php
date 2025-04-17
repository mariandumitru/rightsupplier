<?php

namespace App\Services\Campaign;

use App\Models\Campaign;
use App\Models\User;

class CampaignService implements CampaignServiceInterface
{
    public function wasCampaignBonusAwarded(User $user, string $campaignSlug): bool
    {
        $campaign = $this->getCampaignBySlug($campaignSlug);

        return $campaign && $user->campaigns->contains($campaign->id);
    }

    public function getCampaignBySlug(string $slug): ?Campaign
    {
        return Campaign::where('slug', $slug)->first();
    }

    public function getFirstOfferFreeCreditCampaign(): ?Campaign
    {
        return $this->getCampaignBySlug(self::FIRST_OFFER_FREE_CREDITS_SLUG);
    }
}
