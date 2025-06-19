<?php

use App\Services\Campaign\CampaignServiceInterface;
use App\Services\Company\CompanyServiceInterface;

return [
    "headline"                   => "RightSupplier connects hospitality entrepreneurs with the right suppliers",
    'subheadline'                => 'Reach Active Buyers in Hospitality',
    'suppliers_head_description' => 'RightSupplier connects you directly with businesses searching for your products—no cold outreach, no wasted time. Just relevant leads and real opportunities',
    'clients_head_description'   => 'RightSupplier instantly connects you with suppliers offering exactly what you need. No exhausting searches, no wasted time – just relevant offers and fast solutions for your business.',
    'add_offer'                  => 'Add products to your offer',
    'add_demand'                 => 'Create demand for products',
    'receive_bonus'              => sprintf("Add your offer and receive our %d credits bonus to unlock leads.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'start_today'                => sprintf("Start today and get you %d credits bonus", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'how_it_works'               => 'How it works?',
    'video'                      => "We’re not just another client database that requires endless searching.",
    'supplier_benefits'          => [
        'title'     => "Get Matched with Active Buyers—Effortlessly",
        'benefit_1' => "At RightSupplier, we automatically match you with hospitality businesses actively searching for products like yours, ensuring every lead is relevant.",
        'benefit_2' => "Simply add your offerings to our platform with minimal setup, and let us handle the rest. You’ll receive a notification whenever you have a new lead, so you can focus on your core business while we work to bring clients directly to you.",
        'benefit_3' => "Pay only for the leads that match your offerings.",
        'benefit_4' => sprintf("To demonstrate our commitment to saving you time and maximizing your results, we’re offering %d free credits to unlock your first leads—no risk, just real opportunities.", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    ],
    'client_benefits'            => [
        'title'     => "Find the Right Suppliers—Faster and Smarter",
        'benefit_1' => "Our advanced algorithm connects you directly with suppliers offering exactly what you need, eliminating the hassle of manual searches.",
        'benefit_2' => "Receive offers only from suppliers that align with your specific requirements, so you don’t waste time with irrelevant options.",
        'benefit_3' => "Your details remain private until a match is established, ensuring discretion and relevance in every connection.",
        'benefit_4' => "Creating an account is quick and free. Use an intuitive platform that makes managing your demands easy and stress-free.",
    ],
    'categories'                 => [
        'title'                       => "We Support a Range of Hospitality Categories:",
        'explore_supplier_categories' => "Explore more categories",
        'explore_client_categories'   => "Explore more categories",
    ],
];
