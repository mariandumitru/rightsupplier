<?php

use App\Services\Company\CompanyServiceInterface;

return [
    'subject'             => sprintf("Don't Miss Out on Your %d Credits Bonus!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'greeting'            => "Dear ",
    'add_company_details' => "We noticed that you haven't added your company details to your account yet.",
    'complete_profile'    => sprintf("Complete your profile today and we'll reward you with a bonus of %d credits!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'action'              => "Go to your dashboard.",
    "thank_you"           => "Thank you for using RightSupplier!",
];
