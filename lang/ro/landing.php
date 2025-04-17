<?php

use App\Services\Campaign\CampaignServiceInterface;

$diacritics = ["ă", "â", "î", "ș", "ț",];
return [
    "headline" => "Conectăm antreprenorii din industria ospitalității cu furnizorii potriviți in timp real",
    'subheadline' => 'Ajungi mai ușor la proprietari de restaurante și hoteluri',
    'suppliers_head_description' => 'RightSupplier te conectează automat cu proprietari de restaurante și hoteluri care caută activ produsele tale — Fără contacte reci, fără timp pierdut. Doar lead-uri relevante și oportunități reale.',
    "clients_head_description" => "RightSupplier te conectează instant cu furnizori care oferă exact produsele de care ai nevoie. Fără căutări obositoare, fără pierdere de timp – doar oferte relevante și soluții rapide pentru afacerea ta.",
    'add_offer' => 'Creează-ti oferta chiar acum',
    'add_demand' => 'Adaugă o cerere',
    'how_it_works' => 'Cum functionează?',
    'receive_bonus' => "Creează-ti oferta și intră in posesia bonusului de 20 de credite pentru a debloca lead-uri gratuit.",
    'start_today' => sprintf("Incepe astăzi și primești bonusul de %d credite", CampaignServiceInterface::FIRST_OFFER_FREE_CREDITS_COUNT),
    'video' => "Nu mai pierzi mult timp căutând clienți. Facem noi asta pentru tine în timp real.",
    'supplier_benefits' => [
        'title' => "Cum ajută RightSupplier furnizorii?",
        'benefit_1' => "Te conectăm automat cu afaceri din industria ospitalității care caută  produsele tale, asigurându-ne că fiecare lead este relevant.",
        'benefit_2' => "Adaugă-ți ofertele pe platforma noastră în doar câțiva pași simpli, iar noi ne ocupăm de restul. Vei primi o notificare de fiecare dată când ai un lead nou, astfel încât să te poți concentra pe afacerea ta principală, în timp ce noi aducem clienți direct către tine.",
        'benefit_3' => "Plătești doar pentru lead-urile care se potrivesc ofertei tale.",
        'benefit_4' => "Pentru a demonstra angajamentul nostru de a-ți economisi timpul și a-ți maximiza rezultatele, îți oferim 20 de credite gratuite pentru a debloca primele lead-uri fără riscuri, doar oportunități reale.",
        'offering_20_credits' => "îți oferim 20 de credite gratuite",
    ],
    'client_benefits' => [
        'title' => "Cum ajută RightSupplier clienții?",
        'benefit_1' => "Algoritmul nostru avansat te conectează direct cu furnizori care oferă exact produsele de care ai nevoie, eliminând căutările manuale obositoare.",
        'benefit_2' => "Primești oferte doar de la furnizori care se potrivesc cerințelor tale, astfel încât să nu pierzi timp cu parteneri nepotriviți.",
        'benefit_3' => "Detaliile tale sunt protejate până când se stabilește o potrivire, garantând discreție și relevanță.",
        'benefit_4' => "Crearea contului este rapidă și gratuită. Ai acces la o platformă intuitivă, care face ca gestionarea cerințelor tale să fie cât mai ușoară.",
    ],
    'categories' => [
        'title' => "Alege din lista noastră de categorii de produse HoReCa",
        'explore_supplier_categories' => "Explorează mai multe categorii pentru furnizori",
        'explore_client_categories' => "Explorează mai multe categorii pentru clienți",
    ],
];

