<?php

/*
| Grille tarifaire CAMER AUTO KEY (en francs CFA, FCFA).
| Utilisée par App\Services\PriceCalculator côté serveur et par
| App\Support\Pricing, qui y ajoute les libellés traduits.
*/

return [
    'vehicle_types' => [
        'auto' => ['icon' => '🚗', 'multiplier' => 1.0],
        'pl' => ['icon' => '🚚', 'multiplier' => 1.35],
        'moto' => ['icon' => '🏍️', 'multiplier' => 0.85],
    ],

    'needs' => [
        'double' => ['base' => 25000],
        'lost' => ['base' => 75000],
        'opening' => ['base' => 90000],
    ],

    'key_types' => [
        'simple' => ['extra' => 0],
        'transponder' => ['extra' => 15000],
        'remote' => ['extra' => 30000],
        'smart' => ['extra' => 60000],
        'card' => ['extra' => 60000],
    ],

    'desired_keys' => [
        'generic' => ['extra' => 0],
        'original' => ['extra' => 50000],
    ],

    'second_key_discount' => 0.30,
    'warranty_extension' => 15000,
    'emergency' => 25000,
];
