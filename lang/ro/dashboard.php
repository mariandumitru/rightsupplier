<?php

use App\Services\Campaign\CampaignServiceInterface;

return [
    "my_company"                              => "Compania mea",
    'account'                                 => "Contul lui :name",
    "update_company"                          => "Editeaza",
    "add_company"                             => "Adauga datele companiei",
    "upload_company_logo"                     => "Incarca logo-ul companiei",
    "my_products_and_services"                => "Oferta mea",
    "my_leads"                                => "Lead-uri",
    "top_up_credit"                           => "Incarca credit",
    "top_up_credit_after_company_details"     => "Vei putea incarca credit dupa ce iti vei adauga datele companiei.",
    "my_transactions"                         => "Tranzactii",
    "available"                               => "Disponibile",
    'my_bills'                                => 'Facturile mele',
    'view_transactions_after_company_details' => 'Vei putea accesa istoricul tranzactilor dupa ce iti vei adauga datele companiei.',
    'view_invoices_after_company_details'     => 'Vei putea accesa facturile dupa ce iti vei adauga datele companiei.',
    'no_company_details'                      => "Nu ai adaugat datele companiei.",
    'no_company_offerings'                    => "Vei putea accesa pagina de oferte dupa ce iti vei adauga datele companiei.",
    'no_company_leads'                        => "Vei putea accesa pagina de lead-uri dupa ce iti vei adauga datele companiei.",
    'no_company_credits_bonus'                => sprintf("Adauga datele companiei si obtine un bonus de %d credite.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'back_to_dashboard'                       => 'Inapoi la dashboard',
    'bonus_credits'                           => 'Credite bonus',
    'my_account'                              => 'Contul meu',
    'welcome_back'                            => "Bine ai revenit, :name",
];
