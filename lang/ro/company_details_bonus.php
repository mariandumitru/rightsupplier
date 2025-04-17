<?php

use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Company\CompanyServiceInterface;

return [
    'subject'      => sprintf("Felicitari! Ai primit un bonus de %d de credite!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'greeting'     => 'Salut',
    'good_news'    => sprintf("Vesti bune! RightSupplier te recompenseaza cu %d de credite pentru adaugarea detaliilor despre compania ta!", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'unlock_leads' => "Acceseaza contul tau RightSupplier si foloseste creditele ca sa deblochezi oportunitati noi si sa iti cresti afacerea.",
];
