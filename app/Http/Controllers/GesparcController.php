<?php

namespace App\Http\Controllers;

use App\Models\Carburants;
use App\Models\Dispositions;
use App\Models\Vehicules;

class GesparcController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GESPARC', 'titre' => 'Parc automobile', 'route' => 'gesparc'];
    }

    protected function catalogue(): array
    {
        return [
            'vehicules' => [
                'label' => 'Véhicules',
                'model' => Vehicules::class,
                'cle' => 'num_vehi',
                'champs' => [
                    ['name' => 'num_vehi', 'label' => 'Numéro', 'max' => 20, 'required' => true],
                    ['name' => 'imma_vehi', 'label' => 'Immatriculation', 'max' => 30, 'required' => true],
                    ['name' => 'marq_vehi', 'label' => 'Marque', 'max' => 70],
                    ['name' => 'modele', 'label' => 'Modèle', 'max' => 100],
                    ['name' => 'designation_veh', 'label' => 'Désignation', 'max' => 255],
                    ['name' => 'coul_vehi', 'label' => 'Couleur', 'max' => 15],
                    ['name' => 'carb_vehi', 'label' => 'Carburant', 'type' => 'select', 'options' => 'carburants', 'max' => 15],
                    ['name' => 'date_acqui', 'label' => 'Acquisition', 'type' => 'date'],
                    ['name' => 'present_parc', 'label' => 'Présent au parc', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'prix_loc_jour', 'label' => 'Prix location / jour', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'num_vehi', 'label' => 'N°'],
                    ['name' => 'imma_vehi', 'label' => 'Immatriculation'],
                    ['name' => 'marq_vehi', 'label' => 'Marque'],
                    ['name' => 'modele', 'label' => 'Modèle'],
                    ['name' => 'carb_vehi', 'label' => 'Carburant'],
                    ['name' => 'present_parc', 'label' => 'Parc'],
                ],
            ],
            'dispositions' => [
                'label' => 'Dispositions',
                'model' => Dispositions::class,
                'numero' => ['colonne' => 'num_dispo', 'type' => 'code', 'prefixe' => 'DP'],
                'defauts' => ['userinsert' => '__user__', 'etat_omd' => 'EN COURS'],
                'champs' => [
                    ['name' => 'num_vehi', 'label' => 'Véhicule', 'type' => 'select', 'options' => 'vehicules', 'max' => 20, 'required' => true],
                    ['name' => 'matri_emp', 'label' => 'Conducteur', 'type' => 'select', 'options' => 'agents', 'max' => 20],
                    ['name' => 'date_depart_siege', 'label' => 'Départ siège', 'type' => 'date'],
                    ['name' => 'date_retour_siege', 'label' => 'Retour siège', 'type' => 'date'],
                    ['name' => 'distance', 'label' => 'Distance', 'type' => 'number'],
                    ['name' => 'etat_omd', 'label' => 'État', 'type' => 'select', 'options' => 'etat_dispo', 'max' => 20],
                    ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'num_dispo', 'label' => 'N°'],
                    ['name' => 'num_vehi', 'label' => 'Véhicule'],
                    ['name' => 'matri_emp', 'label' => 'Conducteur'],
                    ['name' => 'date_depart_siege', 'label' => 'Départ', 'date' => true],
                    ['name' => 'etat_omd', 'label' => 'État'],
                ],
            ],
            'carburants' => [
                'label' => 'Carburants',
                'model' => Carburants::class,
                'cle' => 'lib_car',
                'champs' => [
                    ['name' => 'lib_car', 'label' => 'Libellé', 'max' => 10, 'required' => true],
                    ['name' => 'prix_litre', 'label' => 'Prix au litre', 'type' => 'number'],
                    ['name' => 'qute_stock', 'label' => 'Stock', 'type' => 'number'],
                    ['name' => 'codep', 'label' => 'Code produit', 'type' => 'select', 'options' => 'produits', 'max' => 10],
                    ['name' => 'code_pays', 'label' => 'Pays', 'type' => 'select', 'options' => 'pays', 'max' => 20],
                ],
                'colonnes' => [
                    ['name' => 'lib_car', 'label' => 'Libellé'],
                    ['name' => 'prix_litre', 'label' => 'Prix / L', 'nombre' => 0],
                    ['name' => 'qute_stock', 'label' => 'Stock', 'nombre' => 3],
                    ['name' => 'code_pays', 'label' => 'Pays'],
                ],
            ],
        ];
    }
}
