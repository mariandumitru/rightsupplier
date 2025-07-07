<?php

use App\Services\Campaign\CampaignServiceInterface;

$diacritics = ["ă", "â", "î", "ș", "ț",];

return [
    "headline"                   => "Găsește cei mai buni furnizori pentru restaurantul, hotelul sau cafeneaua ta",
    "subheadline"                => "RightSupplier conectează afacerile HoReCa din România și Europa cu furnizori de încredere pentru produse alimentare, băuturi, echipamente și multe altele.",
    'suppliers_head_description' => 'RightSupplier te conectează automat cu proprietari de restaurante și hoteluri care caută activ produsele tale — Fără contacte reci, fără timp pierdut. Doar lead-uri relevante și oportunități reale.',
    "clients_head_description"   => "RightSupplier te conectează instant cu furnizori care oferă exact produsele de care ai nevoie. Fără căutări obositoare, fără pierdere de timp – doar oferte relevante și soluții rapide pentru afacerea ta.",
    'add_offer'                  => 'Creează-ti oferta chiar acum',
    'add_demand'                 => 'Solicită oferte de la furnizori',
    'how_it_works'               => 'Cum functionează?',
    'receive_bonus'              => "Creează-ti oferta și intră in posesia bonusului de 20 de credite pentru a debloca lead-uri gratuit.",
    'start_today'                => sprintf("Incepe astăzi și primești bonusul de %d credite", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'video'                      => "Nu mai pierzi mult timp căutând clienți. Facem noi asta pentru tine în timp real.",
    'supplier_benefits'          => [
        'title'               => "Cum ajută RightSupplier furnizorii?",
        'benefit_1'           => "Te conectăm automat cu afaceri din industria ospitalității care caută  produsele tale, asigurându-ne că fiecare lead este relevant.",
        'benefit_2'           => "Adaugă-ți ofertele pe platforma noastră în doar câțiva pași simpli, iar noi ne ocupăm de restul. Vei primi o notificare de fiecare dată când ai un lead nou, astfel încât să te poți concentra pe afacerea ta principală, în timp ce noi aducem clienți direct către tine.",
        'benefit_3'           => "Plătești doar pentru lead-urile care se potrivesc ofertei tale.",
        'benefit_4'           => "Pentru a demonstra angajamentul nostru de a-ți economisi timpul și a-ți maximiza rezultatele, îți oferim 20 de credite gratuite pentru a debloca primele lead-uri fără riscuri, doar oportunități reale.",
        'offering_20_credits' => "îți oferim 20 de credite gratuite",
    ],
    'client_benefits'            => [
        "title"     => "De ce afacerile HoReCa aleg RightSupplier",
        "benefit_1" => "Economisește ore de căutare: Conectează-te instant cu furnizori pentru restaurante, hoteluri, cafenele și firme de catering din România și întreaga Europă.",
        "benefit_2" => "Oferte relevante doar pentru tine: Primești oferte doar de la furnizori interesați de nevoile tale specifice, fără emailuri sau apeluri inutile.",
        "benefit_3" => "Confidențial și sigur: Datele tale de contact rămân private până când decizi să colaborezi cu un furnizor.",
        "benefit_4" => "Compară mai multe oferte: Primește rapid prețuri pentru pentru produse alimentare, băuturi, echipamente, servicii și multe altele.",
        "benefit_5" => "Gratuit pentru afacerile din HoReCa: Poți solicita și primi oferte fără niciun cost.",
    ],
    "categories"                 => [
        "headline"           => "Descoperă categorii de produse pentru restaurante, hoteluri, cafenele și firme de catering din România și Europa",
        "subheadline"        => "RightSupplier conectează afacerile HoReCa cu furnizori de încredere pentru alimente, băuturi, echipamente, textile și multe altele.",
        "explore_categories" => "Găsește un furnizor pentru orice categorie HoReCa",
    ],
];

