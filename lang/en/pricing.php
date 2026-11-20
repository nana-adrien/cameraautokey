<?php

return [
    'vehicle_types' => [
        'auto' => ['label' => 'Car & 4x4', 'hint' => 'Saloon, SUV, pick-up, van'],
        'pl' => ['label' => 'Truck & bus', 'hint' => 'Rigid truck, tractor unit, minibus'],
        'moto' => ['label' => 'Two-wheelers', 'hint' => 'Motorbike, scooter, tricycle'],
    ],

    'needs' => [
        'double' => ['label' => 'I still have a key and want a duplicate', 'hint' => 'One key works: we copy it exactly'],
        'lost' => ['label' => 'I have no key left', 'hint' => 'Keys lost, stolen or all out of service'],
        'opening' => ['label' => 'My vehicle is locked and I have no key', 'hint' => 'We open the vehicle, then make a key'],
    ],

    'key_types' => [
        'simple' => [
            'label' => 'Mechanical key',
            'hint' => 'Metal blade only',
            'tooltip' => 'A cut blade with no electronics: common on older vehicles, trucks and many motorbikes.',
        ],
        'transponder' => [
            'label' => 'Transponder key',
            'hint' => 'Plastic head, no buttons',
            'tooltip' => 'The head holds a coded chip recognised by the immobiliser. Without programming, the engine will not start.',
        ],
        'remote' => [
            'label' => 'Remote key',
            'hint' => 'Fixed or folding, with remote locking',
            'tooltip' => 'Blade (fixed or retractable) and buttons to lock the doors. You start the car by turning the key.',
        ],
        'smart' => [
            'label' => 'Keyless entry key',
            'hint' => 'Start / Stop button ignition',
            'tooltip' => 'A fob with no visible blade: keep it in your pocket and start the vehicle with the button.',
        ],
        'card' => [
            'label' => 'Start card',
            'hint' => 'Credit-card format',
            'tooltip' => 'A flat card inserted into a reader or kept on you, notably on Renault models.',
        ],
    ],

    'desired_keys' => [
        'generic' => ['label' => 'Compatible range', 'hint' => 'Professional quality, best value for money'],
        'original' => ['label' => 'Original range', 'hint' => 'Manufacturer part, with its logo'],
    ],

    'configurator' => [
        'next_1' => 'Continue to location →',
        'next_2' => 'Review my request →',
        'next_3' => 'Send my request ✓',
        'sending' => 'Sending…',
        'recap' => [
            'vehicle' => 'Vehicle',
            'need' => 'Need',
            'key_type' => 'Key type',
            'desired_key' => 'Preferred key',
            'quantity' => 'Quantity',
            'one_key' => '1 key',
            'two_keys' => '2 keys (2nd key −30%)',
            'protection' => 'Protection',
            'warranty' => '1-year warranty extension',
            'option' => 'Option',
            'emergency' => 'Emergency call-out',
            'vehicle_filled' => 'Vehicle details',
            'address' => 'Address',
            'empty' => 'Select your options<br>to see your summary',
        ],
        'validation' => [
            'vehicle_type' => 'Choose the vehicle type.',
            'need' => 'Tell us what you need.',
            'key_type' => 'Choose your vehicle’s key type.',
            'vehicle_info' => 'Enter the plate, make / model and year (4 digits).',
            'address' => 'Enter the address or a landmark, the district and the city.',
            'contact' => 'Enter your name, phone number and a valid e-mail.',
        ],
        'vehicle_info' => [
            'plate' => 'Plate',
            'model' => 'Make / model',
            'type' => 'Vehicle type',
            'need' => 'Need',
            'key_type' => 'Key type',
            'desired_key' => 'Preferred key',
            'options' => 'Options',
            'warranty' => '1-year warranty',
            'emergency' => 'Emergency',
            'none' => 'None',
            'address' => 'Address',
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'E-mail',
            'notes' => 'Details',
        ],
        'geo' => [
            'unsupported' => 'Geolocation is not available on this device.',
            'searching' => 'Finding your position…',
            'found' => '✓ Position detected and added to the details. Check the street, district and city.',
            'gps_only' => '✓ GPS position added to the details. Complete the street or landmark, district and city.',
            'denied' => 'Position denied or unavailable. Please enter the address below.',
            'gps_prefix' => 'GPS position:',
            'photon_lang' => 'en',
        ],
    ],
];
