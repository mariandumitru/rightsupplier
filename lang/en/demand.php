<?php

use App\Services\Demand\DemandServiceInterface;

return [
    'short_description'       => 'Short products or services description',
    'description_placeholder' => 'Eg: 40 bottles of wine: 10 Château Lafite Rothschild, 10 Domaine Etienne Guigal, 20 Giuseppe Quintarelli. 10kg of Wagyu, 20kg 0f Angus.',
    'already_in_list'         => "Already in demands list",
    'add'                     => 'Add demand',
    'created_notification'    => [
        'subject'  => 'Your demand for :demand was approved',
        'greeting' => 'Great news :company! Your demand for :demand was approved.',
        'line'     => 'Now wait for the right supplier to contact you.',
    ],
    "view_your_demands"       => "View all your requests",
    "list_empty."             => "Your demands list is empty.",
    'quantity'                => "Quantity",
    'max_budget'              => "Maximum budget in EUR",
    'certifications'          => 'Certifications',
    'specifications'          => 'Specifications',
    'urgency_level'           => 'Urgency level',
    'order_frequency'         => 'Order frequency',
    'choose_urgency_level'    => 'Choose urgency level',
    'choose_order_frequency'    => 'Choose order frequency',
    'urgent' => 'Urgent',
    'low_priority' => 'Low priority',
    'specifications_placeholder' => 'Technical specifications, dimensions, units of measurement etc',
    DemandServiceInterface::ORDER_FREQUENCY_ONE_TIME_ONLY => 'One time only',
    DemandServiceInterface::ORDER_FREQUENCY_DAILY => 'Daily',
    DemandServiceInterface::ORDER_FREQUENCY_WEEKLY => 'Weekly',
    DemandServiceInterface::ORDER_FREQUENCY_TWICE_A_MONTH => 'Twice a month',
    DemandServiceInterface::ORDER_FREQUENCY_MONTHLY => 'Monthly',
    'add_demand_details' => "Add demand details",
    'my_demands' => 'My demands',
    'back_to_demands' => 'Back to my demands',
    'complete_demand' => "Complete your demand",
    'signup' => 'Signup and let the right suppliers get in touch with you!',
    'delete_confirmation' => "Are you sure you want to delete this demand?",
];
