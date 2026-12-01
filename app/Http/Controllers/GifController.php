<?php

namespace App\Http\Controllers;

use App\Models\FlotAutos;
use App\Models\PAffectflotte;
use App\Models\PFlotte;
use App\Models\PSerieflotte;

class GifController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GIF', 'titre' => 'Flotte', 'route' => 'gif'];
    }

    protected function catalogue(): array
    {
        return [
            'unites' => [
                'label' => 'Unités',
                'model' => PFlotte::class,
                'cle' => 'num_flotte',
                'champs' => [
                    ['name' => 'num_flotte', 'label' => 'Numéro', 'max' => 20, 'required' => true],
                    ['name' => 'ref_serie', 'label' => 'Série', 'type' => 'select', 'options' => 'series', 'max' => 15, 'required' => true],
                    ['name' => 'etat_flotte', 'label' => 'État', 'max' => 15],
                    ['name' => 'util_flotte', 'label' => 'Utilisation', 'type' => 'select', 'options' => 'util_flotte', 'max' => 15],
                ],
                'colonnes' => [
                    ['name' => 'num_flotte', 'label' => 'N°'],
                    ['name' => 'ref_serie', 'label' => 'Série'],
                    ['name' => 'etat_flotte', 'label' => 'État'],
                    ['name' => 'util_flotte', 'label' => 'Utilisation'],
                ],
                'defauts' => ['util_flotte' => 'Non Attribué', 'utilwha_flotte' => 'NON'],
            ],
            'series' => [
                'label' => 'Séries',
                'model' => PSerieflotte::class,
                'cle' => 'ref_serie',
                'champs' => [
                    ['name' => 'ref_serie', 'label' => 'Référence', 'max' => 15, 'required' => true],
                    ['name' => 'lib_serie', 'label' => 'Libellé', 'max' => 15, 'required' => true],
                    ['name' => 'pays', 'label' => 'Pays', 'type' => 'select', 'options' => 'pays', 'max' => 50],
                ],
                'colonnes' => [
                    ['name' => 'ref_serie', 'label' => 'Référence'],
                    ['name' => 'lib_serie', 'label' => 'Libellé'],
                    ['name' => 'pays', 'label' => 'Pays'],
                ],
            ],
            'affectations' => [
                'label' => 'Affectations',
                'model' => PAffectflotte::class,
                'champs' => [
                    ['name' => 'num_flotte', 'label' => 'Unité', 'type' => 'select', 'options' => 'unites', 'max' => 20, 'required' => true],
                    ['name' => 'ref_utilflotte', 'label' => 'Utilisateur', 'type' => 'select', 'options' => 'agents', 'max' => 50, 'required' => true],
                    ['name' => 'moisaffect', 'label' => 'Mois', 'max' => 20],
                    ['name' => 'observ', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'num_flotte', 'label' => 'Unité'],
                    ['name' => 'ref_utilflotte', 'label' => 'Utilisateur'],
                    ['name' => 'moisaffect', 'label' => 'Mois'],
                    ['name' => 'observ', 'label' => 'Observation'],
                ],
            ],
            'flottes' => [
                'label' => 'Flottes auto',
                'model' => FlotAutos::class,
                'champs' => [
                    ['name' => 'libelle', 'label' => 'Libellé', 'max' => 50, 'required' => true],
                    ['name' => 'statut', 'label' => 'Statut', 'type' => 'select', 'options' => 'statut_flotte', 'max' => 50],
                    ['name' => 'debut', 'label' => 'Début', 'type' => 'date'],
                    ['name' => 'fin', 'label' => 'Fin', 'type' => 'date'],
                    ['name' => 'num_police_assurance', 'label' => 'Police d’assurance', 'max' => 50],
                    ['name' => 'is_active', 'label' => 'Active', 'type' => 'select', 'options' => 'vrai_faux', 'max' => 50],
                ],
                'colonnes' => [
                    ['name' => 'libelle', 'label' => 'Libellé'],
                    ['name' => 'statut', 'label' => 'Statut'],
                    ['name' => 'debut', 'label' => 'Début', 'date' => true],
                    ['name' => 'fin', 'label' => 'Fin', 'date' => true],
                    ['name' => 'is_active', 'label' => 'Active'],
                ],
                'defauts' => ['user_insert' => '__user__', 'date_insert' => '__now__', 'statut' => 'SUSPEND', 'is_active' => 'FAUX'],
            ],
        ];
    }
}
