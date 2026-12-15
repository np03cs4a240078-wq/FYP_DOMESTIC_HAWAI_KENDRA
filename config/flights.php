<?php

return [

    'name' => 'Domestic Hawai Kendra',

    /*
    | The hub airport used for quick-search links and the fare overview cards.
    */
    'hub' => 'KTM',

    'cities' => [
        'KTM' => 'Kathmandu',
        'PKR' => 'Pokhara',
        'BWA' => 'Bhairahawa',
        'BIR' => 'Biratnagar',
        'BDP' => 'Bhadrapur',
        'BHR' => 'Bharatpur',
        'KEP' => 'Nepalgunj',
        'DHI' => 'Dhangadhi',
    ],

    'quick_routes' => ['PKR', 'BWA', 'BIR', 'BDP', 'BHR', 'KEP', 'DHI'],

    'defaults' => [
        'origin' => 'KTM',
        'destination' => 'PKR',
        'pax' => 1,
    ],

    'max_pax' => 4,

    'fare_range' => [
        'min' => 6000,
        'max' => 10000,
    ],
];
