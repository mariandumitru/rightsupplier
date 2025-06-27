<?php

use App\Services\Campaign\CampaignServiceInterface;

return [
    "my_company"                              => "My company",
    "update_company"                          => "Update your company's details",
    "add_company"                             => "Add company details",
    "upload_company_logo"                     => "Upload company logo",
    "company_description"                     => "View and update your company details",
    "my_products_and_services"                => "My products and services",
    "my_demands"                              => "Demands",
    "offerings_description"                   => "View and manage your offerings",
    "demands_description"                     => "View and manage your demands",
    "my_leads"                                => "My leads",
    'leads_description'                       => "View and manage your leads",
    "top_up_credit"                           => "Top up your credit",
    "top_up_credit_description"               => "Choose a package that suits your business needs and use the credits to connect with leads efficiently. ",
    "top_up_credit_after_company_details"     => "You will be able to top up your credit once you add your company details",
    "my_transactions"                         => "My transactions",
    'my_transactions_description'             => "View your leads unlock history and your credits purchase history",
    "available"                               => "Available",
    'my_bills'                                => 'My invoices and receipts',
    'view_transactions_after_company_details' => 'You will be able to view your transactions history once you add your company details',
    'view_invoices_after_company_details'     => 'You will be able to view your invoices once you add your company details',
    'no_company_details'                      => "You didn't add your company details.",
    'no_company_offerings'                    => "You will be able to manage your offerings once you add your company details",
    'no_company_leads'                        => "You will be able to manage your leads once you add your company details",
    'no_company_credits_bonus'                => sprintf("Add your company details and get your %d credits signup bonus", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'no_company_demands'                      => "You will be able to manage your demands once you add your company details",
    'back_to_dashboard'                       => 'back to dashboard',
    'bonus_credits'                           => 'Bonus Credits',
    'bonus_credit_description'                => 'See your bonus credits and use them to connect with leads',
    'my_account'                              => 'My account',
    'welcome_back'                            => "Welcome back, :name",
    'account'                                 => ":name's account",
    'see_more'                                => 'See more',
];

