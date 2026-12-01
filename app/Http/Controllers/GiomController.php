<?php

namespace App\Http\Controllers;

use App\Models\CategorieOdm;
use App\Models\OdmMoyensTrans;
use App\Models\OdmTypeTrans;
use App\Models\Ordremissions;
use App\Models\ReglementsOdm;

class GiomController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GIOM', 'titre' => 'Ordres de mission', 'route' => 'giom'];
    }

    protected function catalogue(): array
    {
        return [
            'missions' => [
                'label' => 'Missions',
                'model' => Ordremissions::class,
                'numero' => ['colonne' => 'numero_od', 'type' => 'entier'],
                'champs' => [
                    ['name' => 'ref_od', 'label' => 'Référence', 'max' => 50],
                    ['name' => 'datedep_od', 'label' => 'Date de départ', 'type' => 'date', 'required' => true],
                    ['name' => 'matriinit_od', 'label' => 'Initiateur', 'type' => 'select', 'options' => 'agents', 'max' => 25, 'required' => true],
                    ['name' => 'matribene_od', 'label' => 'Bénéficiaire', 'type' => 'select', 'options' => 'agents', 'max' => 25, 'required' => true],
                    ['name' => 'matrisec_od', 'label' => 'Secrétaire', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                    ['name' => 'refsect_dem', 'label' => 'Section demandeur', 'type' => 'select', 'options' => 'sections', 'max' => 255],
                    ['name' => 'refsect_ben', 'label' => 'Section bénéficiaire', 'type' => 'select', 'options' => 'sections', 'max' => 255],
                    ['name' => 'destination_od', 'label' => 'Destination', 'max' => 255, 'required' => true],
                    ['name' => 'itineraire_od', 'label' => 'Itinéraire', 'max' => 255],
                    ['name' => 'motif_mission', 'label' => 'Motif', 'type' => 'textarea', 'max' => 255],
                    ['name' => 'duree_od', 'label' => 'Durée', 'max' => 255],
                    ['name' => 'transport_od', 'label' => 'Moyen de transport', 'type' => 'select', 'options' => 'moyens', 'max' => 255],
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255],
                    ['name' => 'categorie', 'label' => 'Catégorie', 'type' => 'select', 'options' => 'categoriesodm', 'max' => 15],
                    ['name' => 'type_mission', 'label' => 'Type', 'type' => 'select', 'options' => 'type_mission', 'max' => 20],
                    ['name' => 'etat_od', 'label' => 'État', 'type' => 'select', 'options' => 'etat_mission', 'max' => 25],
                    ['name' => 'situation_od', 'label' => 'Situation', 'type' => 'select', 'options' => 'situation_mission', 'max' => 25],
                    ['name' => 'date_dep_siege', 'label' => 'Départ siège', 'type' => 'date'],
                    ['name' => 'date_ret_theo', 'label' => 'Retour prévu', 'type' => 'date'],
                    ['name' => 'date_ret_reel', 'label' => 'Retour réel', 'type' => 'date'],
                    ['name' => 'matri_ctrl', 'label' => 'Contrôle', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                    ['name' => 'matrigrh', 'label' => 'GRH', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                    ['name' => 'observ', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'numero_od', 'label' => 'N°'],
                    ['name' => 'datedep_od', 'label' => 'Départ', 'date' => true],
                    ['name' => 'matribene_od', 'label' => 'Bénéficiaire'],
                    ['name' => 'destination_od', 'label' => 'Destination'],
                    ['name' => 'etat_od', 'label' => 'État'],
                    ['name' => 'type_mission', 'label' => 'Type'],
                ],
                'defauts' => [
                    'dateinsert_od' => '__now__',
                    'etat_od' => 'SAISIE',
                    'situation_od' => 'ACTIF',
                    'type_mission' => 'EXTERNE',
                    'categorie' => 'A',
                ],
            ],
            'reglements' => [
                'label' => 'Règlements',
                'model' => ReglementsOdm::class,
                'champs' => [
                    ['name' => 'numero_odm', 'label' => 'Mission', 'type' => 'select', 'options' => 'missions', 'max' => 100, 'required' => true],
                    ['name' => 'mois', 'label' => 'Mois', 'max' => 20],
                    ['name' => 'date_debut', 'label' => 'Début', 'type' => 'date', 'required' => true],
                    ['name' => 'date_fin', 'label' => 'Fin', 'type' => 'date', 'required' => true],
                    ['name' => 'nb_jours', 'label' => 'Jours', 'type' => 'number'],
                    ['name' => 'montant', 'label' => 'Montant', 'type' => 'number'],
                    ['name' => 'num_fe', 'label' => 'Fiche d’engagement', 'type' => 'select', 'options' => 'engagements', 'max' => 50],
                    ['name' => 'etat_reglement', 'label' => 'État', 'type' => 'select', 'options' => 'etat_reglement', 'max' => 20],
                    ['name' => 'matri_chef_section', 'label' => 'Chef de section', 'type' => 'select', 'options' => 'agents', 'max' => 50],
                    ['name' => 'matri_chef_sec', 'label' => 'Secrétaire', 'type' => 'select', 'options' => 'agents', 'max' => 50],
                    ['name' => 'matri_adm', 'label' => 'Administration', 'type' => 'select', 'options' => 'agents', 'max' => 50],
                    ['name' => 'matri_compta', 'label' => 'Comptabilité', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                ],
                'colonnes' => [
                    ['name' => 'numero_odm', 'label' => 'Mission'],
                    ['name' => 'mois', 'label' => 'Mois'],
                    ['name' => 'date_debut', 'label' => 'Début', 'date' => true],
                    ['name' => 'date_fin', 'label' => 'Fin', 'date' => true],
                    ['name' => 'montant', 'label' => 'Montant', 'nombre' => 0],
                    ['name' => 'etat_reglement', 'label' => 'État'],
                ],
                'defauts' => ['etat_reglement' => 'RAS', 'afficher' => 'NON'],
            ],
            'categories' => [
                'label' => 'Catégories',
                'model' => CategorieOdm::class,
                'cle' => 'nom_categorie_odm',
                'champs' => [
                    ['name' => 'nom_categorie_odm', 'label' => 'Catégorie', 'max' => 15, 'required' => true],
                    ['name' => 'tranche', 'label' => 'Tranche', 'max' => 200],
                    ['name' => 'frais_mensuels', 'label' => 'Frais mensuels', 'type' => 'number'],
                    ['name' => 'frais_vivres', 'label' => 'Frais de vivres', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'nom_categorie_odm', 'label' => 'Catégorie'],
                    ['name' => 'tranche', 'label' => 'Tranche'],
                    ['name' => 'frais_mensuels', 'label' => 'Frais mensuels', 'nombre' => 0],
                    ['name' => 'frais_vivres', 'label' => 'Vivres', 'nombre' => 0],
                ],
            ],
            'types' => [
                'label' => 'Types de transport',
                'model' => OdmTypeTrans::class,
                'cle' => 'code_type_trans',
                'champs' => [
                    ['name' => 'code_type_trans', 'label' => 'Code', 'max' => 8, 'required' => true],
                    ['name' => 'lib_type_trans', 'label' => 'Libellé', 'max' => 50, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'code_type_trans', 'label' => 'Code'],
                    ['name' => 'lib_type_trans', 'label' => 'Libellé'],
                ],
            ],
            'moyens' => [
                'label' => 'Moyens de transport',
                'model' => OdmMoyensTrans::class,
                'cle' => 'code_moyens_trans',
                'champs' => [
                    ['name' => 'code_moyens_trans', 'label' => 'Code', 'max' => 60, 'required' => true],
                    ['name' => 'code_type_trans', 'label' => 'Type', 'type' => 'select', 'options' => 'typestrans', 'max' => 8, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'code_moyens_trans', 'label' => 'Code'],
                    ['name' => 'code_type_trans', 'label' => 'Type'],
                ],
            ],
        ];
    }
}
