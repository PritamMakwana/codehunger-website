<?php
return [
    'google_ads' => [
        'enabled' => env('SHOW_GOOGLE_ADS', false),
        'client_id' => env('GOOGLE_ADS_CLIENT_ID', 'ca-pub-8475359085748868'),
        'slots' => [
            'header' => [
                'id' => '1967921706',
                'width' => '728px',
                'height' => '90px'
            ],
            'sidebar' => [
                'id' => '1967921706',
                'width' => '300px',
                'height' => '250px'
            ],
            'default_ads' => [
                'id' => '1967921706',
                'width' => '100%',
                'height' => 'auto'
            ]
        ]
    ]
];
