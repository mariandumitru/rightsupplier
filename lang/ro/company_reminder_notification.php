<?php

use App\Services\Company\CompanyServiceInterface;

return [
    'subject'             => sprintf("Nu rata bonusul de %d de credite!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'greeting'            => "Draga ",
    'add_company_details' => "Am observat ca inca nu ai adaugat detaliile companiei.",
    'complete_profile'    => sprintf("Finalizeaza completarea profilului si intra in posesia bonusului de %d de credite gratuite!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'action'              => "Mergi la panoul tau de control.",
    "thank_you"           => "Multumim ca folosesti RightSupplier!",
];
