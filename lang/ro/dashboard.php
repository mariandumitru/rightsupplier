<?php

use App\Services\Campaign\CampaignServiceInterface;

return [
    "my_company"                              => "Companie",
    'account'                                 => "Contul lui :name",
    "update_company"                          => "Editează",
    "add_company"                             => "Adaugă datele companiei",
    "upload_company_logo"                     => "Încarcă logo-ul companiei",
    "company_description"                     => "Vizualizează-ți și editează-ți datele companiei",
    "my_products_and_services"                => "Oferte",
    "my_demands"                              => "Cereri",
    "offerings_description"                   => "Vizualizează-ți și editează-ți ofertele",
    "demands_description"                     => "Vizualizează-ți și editează-ți cererile",
    "my_leads"                                => "Lead-uri",
    'leads_description'                       => "Vizualizează-ți și editează-ți oportunitățile",
    "top_up_credit"                           => "Încărcare credit",
    "top_up_credit_description"               => "Alege un pachet care se potrivește nevoilor afacerii tale și folosește creditele pentru a contacta lead-urile.",
    "top_up_credit_after_company_details"     => "Vei putea încărca credit după ce îți vei adăuga datele companiei.",
    "my_transactions"                         => "Tranzacții",
    'my_transactions_description'             => "Vizualizează-ți istoricul deblocărilor de lead-uri și al achizițiilor de credite",
    "available"                               => "Disponibile",
    'my_bills'                                => 'Facturile mele',
    'view_transactions_after_company_details' => 'Vei putea accesa istoricul tranzacțiilor după ce îți vei adăuga datele companiei.',
    'view_invoices_after_company_details'     => 'Vei putea accesa facturile după ce îți vei adăuga datele companiei.',
    'no_company_details'                      => "Nu ai adăugat datele companiei.",
    'no_company_offerings'                    => "Vei putea accesa pagina de oferte după ce îți vei adăuga datele companiei.",
    'no_company_leads'                        => "Vei putea accesa pagina de lead-uri după ce îți vei adăuga datele companiei.",
    'no_company_credits_bonus'                => sprintf("Adaugă datele companiei și obține un bonus de %d credite.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'no_company_demands'                      => "Vei putea accesa pagina de cereri după ce îți vei adăuga datele companiei.",
    'back_to_dashboard'                       => 'Înapoi la dashboard',

    'credits_history'          => 'Istoricul creditelor',
    'credits_history_description' => 'Vizualizează-ți istoricul achizițiilor și utilizării creditelor',

    'my_account'   => 'Contul meu',
    'welcome_back' => "Bine ai revenit, :name",
    'see_more'     => 'Vezi detalii',
];
