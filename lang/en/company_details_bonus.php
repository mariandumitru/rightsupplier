<?php

use App\Services\Company\CompanyServiceInterface;

return [
    'subject' => sprintf("Congratulations! You've Earned a  %d Credits Bonus!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'greeting' => 'Hello',
    'good_news' => sprintf("Good news! RightSupplier is rewarding you with %d credits for adding your company details to!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'unlock_leads' => "Log into your RightSupplier account and start using these credits to unlock new leads and grow your business.",
];

