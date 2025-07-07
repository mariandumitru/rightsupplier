<?php

use App\Services\Campaign\CampaignServiceInterface;

return [
    "headline"          => "Find the Best Hospitality Suppliers for Your Restaurant, Hotel or Café",
    'subheadline'       => "RightSupplier connects HoReCa businesses in Romania and Europe with trusted suppliers for food, drinks, equipment, and more.",
    'add_offer'         => 'Add products to your offer',
    'add_demand'        => 'Request Offers From Suppliers',
    'receive_bonus'     => sprintf("Add your offer and receive our %d credits bonus to unlock leads.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'start_today'       => sprintf("Start today and get you %d credits bonus", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'how_it_works'      => 'How it works?',
    'video'             => "We’re not just another client database that requires endless searching.",
    'supplier_benefits' => [
        'title'     => "Get Matched with Active Buyers—Effortlessly",
        'benefit_1' => "At RightSupplier, we automatically match you with hospitality businesses actively searching for products like yours, ensuring every lead is relevant.",
        'benefit_2' => "Simply add your offerings to our platform with minimal setup, and let us handle the rest. You’ll receive a notification whenever you have a new lead, so you can focus on your core business while we work to bring clients directly to you.",
        'benefit_3' => "Pay only for the leads that match your offerings.",
        'benefit_4' => sprintf("To demonstrate our commitment to saving you time and maximizing your results, we’re offering %d free credits to unlock your first leads—no risk, just real opportunities.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    ],
    'client_benefits'   => [
        'title'     => "Why HoReCa Businesses Choose RightSupplier",
        'benefit_1' => "Save hours searching: Instantly connect with hospitality suppliers for restaurants, hotels, cafés, and catering businesses in Romania and across Europe.",
        'benefit_2' => "Relevant offers only: Get offers from suppliers interested in your specific needs—no irrelevant emails or cold calls.",
        'benefit_3' => "Private and secure: Your contact details stay confidential until you decide to connect with a supplier.",
        'benefit_4' => "Compare multiple offers: Easily compare prices and services for food, drinks, equipment, and more.",
        'benefit_5' => "Free for hospitality businesses owners: Request and compare offers at no cost.",
    ],
    'categories'        => [
        'headline'           => "Discover hospitality supply categories for restaurants, hotels, cafés, and catering businesses in Romania and across Europe",
        'subheadline'       => "RightSupplier connects HoReCa buyers with trusted suppliers for food, beverages, equipment, textiles, and more.",
        'explore_categories' => "Find a Supplier for Every Hospitality Category",
    ],
];
