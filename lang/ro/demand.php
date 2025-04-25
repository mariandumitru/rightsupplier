<?php

use App\Services\Demand\DemandServiceInterface;

$diacritics = ["ă", "â", "î", "ș", "ț",];

return [
    'short_description'                                   => 'Scurtă descriere a cererii',
    'description'                                         => 'Descriere',
    'description_placeholder'                             => 'Ex: 40 sticle de vin: 10 Château Lafite Rothschild, 10 Domaine Etienne Guigal, 20 Giuseppe Quintarelli. 30kg de carne de vita: 10 kg Wagyu, 20kg Angus.',
    'already_in_list'                                     => "Deja in lista de cereri",
    'add'                                                 => 'Adauga cerere',
    'created_notification'                                => [
        'subject'  => 'Adaugarea cererii tale pentru :demand a fost aprobata',
        'greeting' => 'Vesti bune, :company! Adaugarea cererii tale pentru :demand a fost aprobata.',
        'line'     => 'Acum asteapta ca furnizorul potrivit sa te contacteze.',
    ],
    "view_your_demands"                                   => "Vizualizeaza intreaga lista de cereri",
    "list_empty"                                          => "Lista ta de cereri este goala.",
    'quantity'                                            => "Cantitate minima",
    'max_budget'                                          => "Buget maxim in EUR",
    'certifications'                                      => 'Certificari',
    'specifications'                                      => 'Specificatii tehnice',
    'urgency_level'                                       => 'Nivelul de urgenta',
    'order_frequency'                                     => 'Frecventa comenzilor',
    'choose_urgency_level'                                => 'Alege nivelul de urgenta',
    'choose_order_frequency'                              => 'Alege frecventa comenzilor',
    'urgent'                                              => 'Urgent',
    'low_priority'                                        => 'Prioritate redusa',
    'specifications_placeholder'                          => 'Specificatii tehnice, dimensiuni, unitati de masura etc',
    DemandServiceInterface::ORDER_FREQUENCY_ONE_TIME_ONLY => 'O singura data',
    DemandServiceInterface::ORDER_FREQUENCY_DAILY         => 'Zilnic',
    DemandServiceInterface::ORDER_FREQUENCY_WEEKLY        => 'Saptmanal',
    DemandServiceInterface::ORDER_FREQUENCY_TWICE_A_MONTH => 'De doua ori pe luna',
    DemandServiceInterface::ORDER_FREQUENCY_MONTHLY       => 'Lunar',
    'add_demand_details'                                  => "Adauga detaliile cererii",
    'my_demands'                                          => 'Cererile mele',
    'back_to_demands'                                     => 'Inapoi la cererile mele',
    'complete_demand'                                     => "Finalizează-ți cererea",
    'signup'                                              => 'Înregistrează-te pentru a putea fi contactat de furnizorii potriviti!',
    'delete_confirmation'                                 => "Ești sigur că vrei să ștergi această cerere?",
    'optional_fields'                                     => 'Câmpuri opționale',
    'required'                                            => 'Câmp obligatoriu',
    'tmp_demands_count'                                   => 'Ai :count cereri in asteptare. Click aici pentru a le finaliza.',
    'view_all_demands'                                    => 'Vezi toate cererile',
];
