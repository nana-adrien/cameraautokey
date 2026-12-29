<?php

/*
|--------------------------------------------------------------------------
| Mini-site du garage 3K AUTO SERVICES
|--------------------------------------------------------------------------
| Photos et icônes des prestations ; les textes sont dans
| lang/{locale}/garage.php (App\Support\Garage les assemble).
| Coordonnées (adresse, téléphone, GPS, horaires) : admin → Paramètres.
*/

return [

    // Domaine propre au garage (ex. 3kautoservices.com). Vide : /garage-3k-auto-services sur le site de la boutique.
    'domain' => env('GARAGE_DOMAIN'),

    'hero_slides' => [
        ['f150-pont-elevateur.webp', '55% 55%'],
        ['mecanicien-capot-toyota.webp', '60% 45%'],
        ['atelier-cour.webp', '55% 50%'],
        ['installation-camera-recul.webp', '62% 50%'],
        ['equipe-camer-auto-key.webp', '50% 30%'],
    ],

    'services' => [
        'mecanique-generale' => ['icon' => 'fas fa-cogs', 'photo' => 'f150-pont-elevateur.webp'],
        'vidange-entretien' => ['icon' => 'fas fa-oil-can', 'photo' => 'vidange-moteur.webp'],
        'diagnostic-auto' => ['icon' => 'fas fa-laptop-medical', 'photo' => 'diagnostic-tablette.webp'],
        'freinage' => ['icon' => 'fas fa-compact-disc', 'photo' => 'pont-elevateur-toyota.webp'],
        'suspension-direction-pneus' => ['icon' => 'fas fa-car-side', 'photo' => 'pont-elevateur-toyota.webp'],
        'climatisation' => ['icon' => 'fas fa-snowflake', 'photo' => 'mecanicien-capot-toyota.webp'],
        'electricite-alarme-gps' => ['icon' => 'fas fa-car-battery', 'photo' => 'diagnostic-tablette.webp'],
        'cameras-ecrans' => ['icon' => 'fas fa-video', 'photo' => 'installation-camera-recul.webp'],
        'carrosserie' => ['icon' => 'fas fa-paint-roller', 'photo' => 'atelier-cour.webp'],
    ],

];
