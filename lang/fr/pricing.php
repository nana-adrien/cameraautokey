<?php

return [
    'vehicle_types' => [
        'auto' => ['label' => 'Voiture & 4x4', 'hint' => 'Berline, SUV, pick-up, utilitaire'],
        'pl' => ['label' => 'Camion & bus', 'hint' => 'Porteur, tracteur, minibus'],
        'moto' => ['label' => 'Deux-roues', 'hint' => 'Moto, scooter, tricycle'],
    ],

    'needs' => [
        'double' => ['label' => 'J’ai encore une clé et je veux un double', 'hint' => 'Une clé fonctionne : on la copie à l’identique'],
        'lost' => ['label' => 'Je n’ai plus aucune clé', 'hint' => 'Clés perdues, volées ou toutes hors service'],
        'opening' => ['label' => 'Mon véhicule est fermé et je n’ai pas de clé', 'hint' => 'Ouverture du véhicule, puis fabrication d’une clé'],
    ],

    'key_types' => [
        'simple' => [
            'label' => 'Clé mécanique',
            'hint' => 'Lame métallique uniquement',
            'tooltip' => 'Une lame taillée, sans électronique : fréquente sur les véhicules anciens, les camions et de nombreuses motos.',
        ],
        'transponder' => [
            'label' => 'Clé à puce',
            'hint' => 'Tête en plastique, aucun bouton',
            'tooltip' => 'La tête cache une puce codée reconnue par l’antidémarrage. Sans programmation, le moteur ne démarre pas.',
        ],
        'remote' => [
            'label' => 'Clé à boutons',
            'hint' => 'Fixe ou pliante, avec télécommande',
            'tooltip' => 'Lame (fixe ou rétractable) et boutons pour verrouiller les portes. On démarre en tournant la clé.',
        ],
        'smart' => [
            'label' => 'Clé mains libres',
            'hint' => 'Démarrage par bouton Start / Stop',
            'tooltip' => 'Boîtier sans lame apparente : il reste dans la poche, le véhicule démarre par un bouton.',
        ],
        'card' => [
            'label' => 'Carte de démarrage',
            'hint' => 'Format carte de crédit',
            'tooltip' => 'Carte plate glissée dans un lecteur ou gardée sur soi, notamment chez Renault.',
        ],
    ],

    'desired_keys' => [
        'generic' => ['label' => 'Gamme compatible', 'hint' => 'Qualité professionnelle, le meilleur rapport qualité-prix'],
        'original' => ['label' => 'Gamme origine', 'hint' => 'Pièce du constructeur, avec son logo'],
    ],

    'configurator' => [
        'next_1' => 'Continuer vers la localisation →',
        'next_2' => 'Vérifier ma demande →',
        'next_3' => 'Envoyer ma demande ✓',
        'sending' => 'Envoi en cours…',
        'recap' => [
            'vehicle' => 'Véhicule',
            'need' => 'Besoin',
            'key_type' => 'Type de clé',
            'desired_key' => 'Clé souhaitée',
            'quantity' => 'Quantité',
            'one_key' => '1 clé',
            'two_keys' => '2 clés (2ᵉ clé −30 %)',
            'protection' => 'Protection',
            'warranty' => 'Extension de garantie 1 an',
            'option' => 'Option',
            'emergency' => 'Intervention d’urgence',
            'vehicle_filled' => 'Véhicule renseigné',
            'address' => 'Adresse',
            'empty' => 'Sélectionnez vos options<br>pour voir votre récapitulatif',
        ],
        'validation' => [
            'vehicle_type' => 'Choisissez le type de véhicule.',
            'need' => 'Indiquez votre besoin.',
            'key_type' => 'Choisissez le type de clé de votre véhicule.',
            'vehicle_info' => 'Renseignez la plaque, la marque / le modèle et l’année (4 chiffres).',
            'address' => 'Renseignez l’adresse ou un repère, le quartier et la ville.',
            'contact' => 'Renseignez votre nom, votre téléphone et un e-mail valide.',
        ],
        'vehicle_info' => [
            'plate' => 'Plaque',
            'model' => 'Marque / modèle',
            'type' => 'Type de véhicule',
            'need' => 'Besoin',
            'key_type' => 'Type de clé',
            'desired_key' => 'Clé souhaitée',
            'options' => 'Options',
            'warranty' => 'Garantie 1 an',
            'emergency' => 'Urgence',
            'none' => 'Aucune',
            'address' => 'Adresse',
            'name' => 'Nom',
            'phone' => 'Téléphone',
            'email' => 'E-mail',
            'notes' => 'Précisions',
        ],
        'geo' => [
            'unsupported' => 'La géolocalisation n’est pas disponible sur cet appareil.',
            'searching' => 'Recherche de votre position…',
            'found' => '✓ Position détectée et ajoutée aux précisions. Vérifiez la rue, le quartier et la ville.',
            'gps_only' => '✓ Position GPS ajoutée aux précisions. Complétez la rue ou un repère, le quartier et la ville.',
            'denied' => 'Position refusée ou indisponible. Merci de saisir l’adresse ci-dessous.',
            'gps_prefix' => 'Position GPS :',
            'photon_lang' => 'fr',
        ],
    ],
];
