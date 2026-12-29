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
        ['mecanicien-sous-capot.webp', '60% 45%'],
        ['cour-atelier.webp', '55% 50%'],
        ['installation-camera-360.webp', '62% 50%'],
        ['equipe-camer-auto-key.webp', '50% 30%'],
    ],

    'services' => [
        'mecanique-generale' => ['icon' => 'fas fa-cogs', 'photo' => 'f150-pont-elevateur.webp'],
        'vidange-entretien' => ['icon' => 'fas fa-oil-can', 'photo' => 'vidange-moteur.webp'],
        'diagnostic-auto' => ['icon' => 'fas fa-laptop-medical', 'photo' => 'diagnostic-sur-tablette.webp'],
        'freinage' => ['icon' => 'fas fa-compact-disc', 'photo' => 'pont-elevateur-toyota.webp'],
        'suspension-direction-pneus' => ['icon' => 'fas fa-car-side', 'photo' => 'pont-elevateur-toyota.webp'],
        'climatisation' => ['icon' => 'fas fa-snowflake', 'photo' => 'mecanicien-sous-capot.webp'],
        'electricite-alarme-gps' => ['icon' => 'fas fa-car-battery', 'photo' => 'diagnostic-sur-tablette.webp'],
        'cameras-ecrans' => ['icon' => 'fas fa-video', 'photo' => 'installation-camera-360.webp'],
        'carrosserie' => ['icon' => 'fas fa-paint-roller', 'photo' => 'cour-atelier.webp'],
    ],

];
