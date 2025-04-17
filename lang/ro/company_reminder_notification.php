<?php

use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Company\CompanyServiceInterface;

return [
    'subject'             => sprintf("Nu rata bonusul de %d de credite!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'greeting'            => "Draga ",
    'add_company_details' => "Am observat ca inca nu ai adaugat detaliile companiei.",
    'complete_profile'    => sprintf("Finalizeaza completarea profilului si intra in posesia bonusului de %d de credite gratuite!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'action'              => "Mergi la panoul tau de control.",
    "thank_you"           => "Multumim ca folosesti RightSupplier!",
];
