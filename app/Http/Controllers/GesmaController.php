<?php

namespace App\Http\Controllers;

use App\Models\AssuranceMarche;
use App\Models\Assureur;
use App\Models\Avenant;
use App\Models\Chantiers;
use App\Models\Maitreouvrage;
use App\Models\Pays;
use App\Models\Site;
use App\Models\Tamarche;

class GesmaController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GESMA', 'titre' => 'Marchés', 'route' => 'gesma'];
    }

    protected function catalogue(): array
    {
        return [
            'marches' => [
                'label' => 'Marchés',
                'model' => Tamarche::class,
                'cle' => 'ref_mar',
                'champs' => [
                    ['name' => 'ref_mar', 'label' => 'Référence', 'max' => 255, 'required' => true],
                    ['name' => 'intitule_mar', 'label' => 'Intitulé', 'type' => 'textarea', 'required' => true],
                    ['name' => 'code_mou', 'label' => 'Maître d’ouvrage', 'type' => 'select', 'options' => 'maitres', 'max' => 16],
                    ['name' => 'code_pays', 'label' => 'Pays', 'type' => 'select', 'options' => 'pays', 'max' => 16],
                    ['name' => 'type_mar', 'label' => 'Type', 'type' => 'select', 'options' => 'type_marche', 'max' => 255],
                    ['name' => 'etat_mar', 'label' => 'État', 'type' => 'select', 'options' => 'etat_marche', 'max' => 20],
                    ['name' => 'annee_mar', 'label' => 'Année', 'max' => 7],
                    ['name' => 'finance', 'label' => 'Financement', 'max' => 255],
                    ['name' => 'montantht_mar', 'label' => 'Montant HT', 'type' => 'number'],
                    ['name' => 'montanttt_mar', 'label' => 'Montant TTC', 'type' => 'number'],
                    ['name' => 'delaiexe_mar', 'label' => 'Délai d’exécution', 'type' => 'number'],
                    ['name' => 'valdelai', 'label' => 'Unité du délai', 'type' => 'select', 'options' => 'unite_delai', 'max' => 5],
                    ['name' => 'datesign_mar', 'label' => 'Signature', 'type' => 'date'],
                    ['name' => 'dateenreg_mar', 'label' => 'Enregistrement', 'type' => 'date'],
                    ['name' => 'datefin_mar', 'label' => 'Fin', 'type' => 'date'],
                    ['name' => 'desc_mar', 'label' => 'Description', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'ref_mar', 'label' => 'Référence'],
                    ['name' => 'intitule_mar', 'label' => 'Intitulé'],
                    ['name' => 'type_mar', 'label' => 'Type'],
                    ['name' => 'montanttt_mar', 'label' => 'TTC', 'nombre' => 0],
                    ['name' => 'etat_mar', 'label' => 'État'],
                ],
                'defauts' => ['etat_mar' => 'SAISIE', 'province_mar' => 'NON', 'valdelai' => 'Mois'],
            ],
            'pays' => [
                'label' => 'Pays',
                'model' => Pays::class,
                'cle' => 'code_pays',
                'champs' => [
                    ['name' => 'code_pays', 'label' => 'Code', 'max' => 16, 'required' => true],
                    ['name' => 'nom_pays', 'label' => 'Nom', 'max' => 60, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'code_pays', 'label' => 'Code'],
                    ['name' => 'nom_pays', 'label' => 'Nom'],
                ],
            ],
            'avenants' => [
                'label' => 'Avenants',
                'model' => Avenant::class,
                'cle' => 'num_avena',
                'champs' => [
                    ['name' => 'num_avena', 'label' => 'Numéro', 'max' => 120, 'required' => true],
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255, 'required' => true],
                    ['name' => 'objet_avena', 'label' => 'Objet', 'type' => 'textarea', 'max' => 255, 'required' => true],
                    ['name' => 'datedeb_avena', 'label' => 'Début', 'type' => 'date'],
                    ['name' => 'datefin_avena', 'label' => 'Fin', 'type' => 'date'],
                    ['name' => 'delaiexe_avena', 'label' => 'Délai', 'type' => 'number'],
                    ['name' => 'valdelai', 'label' => 'Unité du délai', 'type' => 'select', 'options' => 'unite_delai', 'max' => 4],
                    ['name' => 'mont_av_ht', 'label' => 'Montant HT', 'type' => 'number'],
                    ['name' => 'montant_av_ttc', 'label' => 'Montant TTC', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'num_avena', 'label' => 'N°'],
                    ['name' => 'ref_mar', 'label' => 'Marché'],
                    ['name' => 'objet_avena', 'label' => 'Objet'],
                    ['name' => 'montant_av_ttc', 'label' => 'TTC', 'nombre' => 0],
                    ['name' => 'datefin_avena', 'label' => 'Fin', 'date' => true],
                ],
            ],
            'assureurs' => [
                'label' => 'Assureurs',
                'model' => Assureur::class,
                'cle' => 'code',
                'champs' => [
                    ['name' => 'code', 'label' => 'Code', 'max' => 10, 'required' => true],
                    ['name' => 'nom_assureur', 'label' => 'Nom', 'max' => 200, 'required' => true],
                    ['name' => 'sigle_assueur', 'label' => 'Sigle', 'max' => 20],
                ],
                'colonnes' => [
                    ['name' => 'code', 'label' => 'Code'],
                    ['name' => 'nom_assureur', 'label' => 'Nom'],
                    ['name' => 'sigle_assueur', 'label' => 'Sigle'],
                ],
            ],
            'assurances' => [
                'label' => 'Assurances',
                'model' => AssuranceMarche::class,
                'champs' => [
                    ['name' => 'num_police', 'label' => 'N° de police', 'max' => 10, 'required' => true],
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255, 'required' => true],
                    ['name' => 'code_assureur', 'label' => 'Assureur', 'type' => 'select', 'options' => 'assureurs', 'max' => 10, 'required' => true],
                    ['name' => 'date_debut_assur', 'label' => 'Début', 'type' => 'date'],
                    ['name' => 'date_fin_assur', 'label' => 'Fin', 'type' => 'date'],
                    ['name' => 'montant_assur_mar', 'label' => 'Montant', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'num_police', 'label' => 'Police'],
                    ['name' => 'ref_mar', 'label' => 'Marché'],
                    ['name' => 'code_assureur', 'label' => 'Assureur'],
                    ['name' => 'date_fin_assur', 'label' => 'Fin', 'date' => true],
                    ['name' => 'montant_assur_mar', 'label' => 'Montant', 'nombre' => 0],
                ],
            ],
            'chantiers' => [
                'label' => 'Chantiers',
                'model' => Chantiers::class,
                'numero' => ['colonne' => 'num_chan', 'type' => 'entier'],
                'champs' => [
                    ['name' => 'code_chan', 'label' => 'Code', 'max' => 160, 'required' => true],
                    ['name' => 'lib_chan', 'label' => 'Libellé', 'max' => 255, 'required' => true],
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255],
                    ['name' => 'lieu_chant', 'label' => 'Lieu', 'max' => 50],
                    ['name' => 'num_cptechant', 'label' => 'Compte', 'max' => 13],
                    ['name' => 'distance_km', 'label' => 'Distance (km)', 'type' => 'number'],
                    ['name' => 'etat_chantier', 'label' => 'État', 'type' => 'select', 'options' => 'etat_chantier', 'max' => 50],
                ],
                'colonnes' => [
                    ['name' => 'num_chan', 'label' => 'N°'],
                    ['name' => 'code_chan', 'label' => 'Code'],
                    ['name' => 'lib_chan', 'label' => 'Libellé'],
                    ['name' => 'ref_mar', 'label' => 'Marché'],
                    ['name' => 'etat_chantier', 'label' => 'État'],
                ],
                'defauts' => ['etat_chantier' => 'EN COURS'],
            ],
            'sites' => [
                'label' => 'Sites',
                'model' => Site::class,
                'cle' => 'numsite',
                'champs' => [
                    ['name' => 'numsite', 'label' => 'Numéro', 'max' => 50, 'required' => true],
                    ['name' => 'code_site', 'label' => 'Code', 'max' => 150],
                    ['name' => 'lib_sit', 'label' => 'Libellé', 'max' => 80, 'required' => true],
                    ['name' => 'num_chan', 'label' => 'Chantier', 'type' => 'select', 'options' => 'chantiers'],
                    ['name' => 'lieu_site', 'label' => 'Lieu', 'max' => 150],
                    ['name' => 'num_cptesite', 'label' => 'Compte', 'max' => 13],
                    ['name' => 'etat_site', 'label' => 'État', 'type' => 'select', 'options' => 'etat_chantier', 'max' => 50],
                ],
                'colonnes' => [
                    ['name' => 'numsite', 'label' => 'N°'],
                    ['name' => 'lib_sit', 'label' => 'Libellé'],
                    ['name' => 'lieu_site', 'label' => 'Lieu'],
                    ['name' => 'num_chan', 'label' => 'Chantier'],
                    ['name' => 'etat_site', 'label' => 'État'],
                ],
            ],
            'maitres' => [
                'label' => 'Maîtres d’ouvrage',
                'model' => Maitreouvrage::class,
                'cle' => 'code_mou',
                'champs' => [
                    ['name' => 'code_mou', 'label' => 'Code', 'max' => 16, 'required' => true],
                    ['name' => 'nom_mou', 'label' => 'Nom', 'max' => 255, 'required' => true],
                    ['name' => 'adr_mou', 'label' => 'Adresse', 'max' => 255],
                    ['name' => 'tel_mou', 'label' => 'Téléphone', 'max' => 20],
                ],
                'colonnes' => [
                    ['name' => 'code_mou', 'label' => 'Code'],
                    ['name' => 'nom_mou', 'label' => 'Nom'],
                    ['name' => 'tel_mou', 'label' => 'Téléphone'],
                ],
            ],
        ];
    }
}
