<?php

use App\Services\Company\CompanyServiceInterface;

return [
    'subject'      => sprintf("Felicitari! Ai primit un bonus de %d de credite!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'greeting'     => 'Salut',
    'good_news'    => sprintf("Vesti bune! RightSupplier te recompenseaza cu %d de credite pentru adaugarea detaliilor despre compania ta!", CompanyServiceInterface::SIGNUP_BONUS_CREDITS),
    'unlock_leads' => "Acceseaza contul tau RightSupplier si foloseste creditele ca sa deblochezi oportunitati noi si sa iti cresti afacerea.",
];
