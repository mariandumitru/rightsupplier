<?php

use App\Services\Campaign\CampaignServiceInterface;

$diacritics = ["ă", "â", "î", "ș", "ț",];

return [
    "create_offer"         => "Creează-ți oferta",
    "update_offer"         => "Actualizeaza-ți oferta",
    'already_in_list'      => "Deja in lista de oferte",
    'add'                  => 'Adaugă la ofertă',
    'created_notification' => [
        'subject'  => 'Adaugarea :offer in lista de oferte a fost aprobata.',
        'greeting' => 'Vesti bune, :user! Adaugarea :offer in lista de oferte a fost aprobata.',
        'line'     => 'Acum asteapta sa se intample imperecherea cu clientul potrivit si vei avea disponibil urmatorul tau lead..',
    ],
    "view_your_categories" => "Vizualizează-ți intreaga lista de produse si servicii",
    "offerings_list_empty" => "Incă nu ai adăugat nicio ofertă",
    'complete_offer'       => "Finalizează-ți oferta",
    'go_to_your_offer'     => "Mergi la ofertele tale",
    'signup'               => "Înregistrează-te cu emailul și parola pentru a te conecta cu clienți și a crea lead-uri!",
    'company_name'         => "Nume companie",
    'has_leads'            => sprintf('Vești bune! Deja avem lead-uri pregătite pentru tine, așa că finalizează-ți contul și folosește cele de %d credite gratuite pentru a le debloca!', CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'save_to_offer'        => 'Adaugă subcategoriile selectate la ofertele tale',
    'last_update'          => 'Ultima actualizare',
];
