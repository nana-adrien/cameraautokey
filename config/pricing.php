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

    // Supplément ajouté au prix de la clé.
    'needs' => [
        'double' => ['extra' => 0],
        'lost' => ['extra' => 50000],
        'opening' => ['extra' => 65000],
    ],

    // Prix d'une clé selon le modèle du véhicule : affiché sur l'accueil, et bornes du prix estimé.
    'key_types' => [
        'simple' => ['min' => 30000, 'max' => 60000],
        'transponder' => ['min' => 55000, 'max' => 120000],
        'remote' => ['min' => 85000, 'max' => 500000],
        'smart' => ['min' => 85000, 'max' => null],
        'card' => ['min' => 85000, 'max' => 500000],
    ],

    'shell_repair' => ['min' => 15000, 'max' => 40000],

    'desired_keys' => [
        'generic' => ['extra' => 0],
        'original' => ['extra' => 50000],
    ],

    'second_key_discount' => 0.30,
    'warranty_extension' => 15000,
    'emergency' => 25000,
];
