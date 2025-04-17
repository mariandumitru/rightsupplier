<?php

use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Company\CompanyServiceInterface;

return [
    'subject' => sprintf("Congratulations! You've Earned a  %d Credits Bonus!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'greeting' => 'Hello',
    'good_news' => sprintf("Good news! RightSupplier is rewarding you with %d credits for adding your company details to!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'unlock_leads' => "Log into your RightSupplier account and start using these credits to unlock new leads and grow your business.",
];

