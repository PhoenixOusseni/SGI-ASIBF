<?php

return [

    /*
    | Menu principal relevé sur la capture du logiciel SGI-ASIBF.
    | Les écrans de GIFEB reprennent les entrées visibles dans le document.
    */

    'groups' => [
        [
            'label' => 'Besoins et engagements',
            'modules' => ['gifeb', 'gife'],
        ],
        [
            'label' => 'Stocks et matériel',
            'modules' => ['gis', 'gipd', 'gesparc', 'gif'],
        ],
        [
            'label' => 'Personnel et missions',
            'modules' => ['g4j', 'gesma', 'gide', 'giom'],
        ],
        [
            'label' => 'Pilotage',
            'modules' => ['gpi', 'gih', 'sid'],
        ],
    ],

    'modules' => [
        'gifeb' => [
            'code' => 'GIFEB',
            'title' => 'Fiches d’expression des besoins',
            'summary' => 'Initier une fiche, la faire approuver, puis la transmettre au contrôle et à la comptabilité.',
            'screens' => [
                ['slug' => 'initiation', 'title' => 'Initiation de la FB', 'summary' => 'Création de la fiche d’expression des besoins.'],
                ['slug' => 'approbation-section', 'title' => 'Approbation chef de section', 'summary' => 'Avis et validation du chef de section.'],
                ['slug' => 'validation-controle', 'title' => 'Validation contrôle de gestion', 'summary' => 'Contrôle de gestion avant engagement.'],
                ['slug' => 'controle-comptabilite', 'title' => 'Contrôle comptabilité', 'summary' => 'Vérification comptable de la fiche.'],
                ['slug' => 'consultation', 'title' => 'Consultation', 'summary' => 'Lecture des fiches selon leur état.'],
                ['slug' => 'transformation', 'title' => 'Transformation', 'summary' => 'Transformation d’une fiche de besoins.'],
                ['slug' => 'fiches-traitees', 'title' => 'Fiches traitées', 'summary' => 'Fiches déjà passées dans le circuit.'],
                ['slug' => 'affectations', 'title' => 'Affectation des agents', 'summary' => 'Rattachement d’un agent à une sous-section.'],
            ],
        ],
        'gife' => [
            'code' => 'GIFE',
            'title' => 'Fiches d’engagement',
            'summary' => 'Engager la dépense à partir des besoins validés et suivre le circuit de la fiche.',
            'screens' => [
                ['slug' => 'initiation', 'title' => 'Initiation FE', 'summary' => 'Création et suivi des fiches en saisie.'],
                ['slug' => 'approbation-section', 'title' => 'Approbation chef de section', 'summary' => 'Avis du chef de section.'],
                ['slug' => 'validation-controle', 'title' => 'Validation du contrôle de gestion', 'summary' => 'Contrôle de gestion de la fiche.'],
                ['slug' => 'controle-prix', 'title' => 'Approbation du contrôle de prix', 'summary' => 'Contrôle des prix avant la comptabilité.'],
                ['slug' => 'approbation-compta', 'title' => 'Approbation de la comptabilité', 'summary' => 'Validation comptable de l’engagement.'],
                ['slug' => 'consultation', 'title' => 'Consultation FE', 'summary' => 'Lecture de toutes les fiches.'],
                ['slug' => 'recherche', 'title' => 'Recherche', 'summary' => 'Recherche par numéro, section, auteur ou état.'],
            ],
        ],
        'gis' => [
            'code' => 'GIS',
            'title' => 'Stocks',
            'summary' => 'Produits, magasins, entrées, sorties et valorisation du stock.',
            'screens' => [],
        ],
        'gesparc' => [
            'code' => 'GESPARC',
            'title' => 'Parc automobile',
            'summary' => 'Véhicules, dispositions, carburant et suivi du parc.',
            'screens' => [],
        ],
        'g4j' => [
            'code' => 'G4J',
            'title' => 'Journaliers',
            'summary' => 'Journaliers, équipes et pointages.',
            'screens' => [],
        ],
        'gesma' => [
            'code' => 'GESMA',
            'title' => 'Marchés',
            'summary' => 'Marchés, avenants, assurances et exécution contractuelle.',
            'screens' => [],
        ],
        'gipd' => [
            'code' => 'GIPD',
            'title' => 'Pièces détachées',
            'summary' => 'Entrées, dotations et interventions sur les pièces.',
            'screens' => [],
        ],
        'gide' => [
            'code' => 'GIDE',
            'title' => 'Demandes d’emploi',
            'summary' => 'Postulants et demandes d’emploi.',
            'screens' => [],
        ],
        'gif' => [
            'code' => 'GIF',
            'title' => 'Flotte',
            'summary' => 'Flotte, séries et affectations de véhicules.',
            'screens' => [],
        ],
        'gpi' => [
            'code' => 'GPI',
            'title' => 'Registre d’imputation',
            'summary' => 'Imputation des opérations et suivi du registre.',
            'screens' => [],
        ],
        'giom' => [
            'code' => 'GIOM',
            'title' => 'Ordres de mission',
            'summary' => 'Préparation, moyens de transport et règlements des missions.',
            'screens' => [],
        ],
        'gih' => [
            'code' => 'GIH',
            'title' => 'Historiques',
            'summary' => 'Historique des mouvements et des mises à jour.',
            'screens' => [],
        ],
        'sid' => [
            'code' => 'SID',
            'title' => 'Information décisionnelle',
            'summary' => 'Lecture croisée des activités pour le pilotage.',
            'screens' => [],
        ],
    ],

];
