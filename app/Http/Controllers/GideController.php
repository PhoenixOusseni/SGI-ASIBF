<?php

namespace App\Http\Controllers;

use App\Models\Postulants;

class GideController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GIDE', 'titre' => 'Demandes d’emploi', 'route' => 'gide'];
    }

    protected function catalogue(): array
    {
        return [
            'demandes' => [
                'label' => 'Demandes',
                'model' => Postulants::class,
                'cle' => 'ref_post',
                'champs' => [
                    ['name' => 'ref_post', 'label' => 'Référence', 'max' => 25, 'required' => true],
                    ['name' => 'nompren_post', 'label' => 'Nom et prénom', 'max' => 255, 'required' => true],
                    ['name' => 'sexe_post', 'label' => 'Sexe', 'type' => 'select', 'options' => 'sexe', 'max' => 1],
                    ['name' => 'naiss_post', 'label' => 'Naissance', 'type' => 'date'],
                    ['name' => 'age_post', 'label' => 'Âge', 'type' => 'number'],
                    ['name' => 'tel_post', 'label' => 'Téléphone', 'max' => 100],
                    ['name' => 'numerocnib', 'label' => 'CNIB', 'max' => 25],
                    ['name' => 'typedem', 'label' => 'Type de demande', 'type' => 'select', 'options' => 'type_demande', 'max' => 10],
                    ['name' => 'date_depot', 'label' => 'Dépôt', 'type' => 'date', 'required' => true],
                    ['name' => 'special_post', 'label' => 'Spécialité', 'max' => 255],
                    ['name' => 'niveau', 'label' => 'Niveau', 'max' => 255],
                    ['name' => 'serie_post', 'label' => 'Série', 'max' => 10],
                    ['name' => 'dip_cepe', 'label' => 'CEPE', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'dip_bepc', 'label' => 'BEPC', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'dip_bac', 'label' => 'BAC', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'dip_dut', 'label' => 'DUT', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'dip_lic', 'label' => 'Licence', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'dip_ing', 'label' => 'Ingénieur', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'permis', 'label' => 'Permis', 'max' => 50],
                    ['name' => 'anpermis', 'label' => 'Année du permis', 'max' => 4],
                    ['name' => 'noteent1', 'label' => 'Note entretien 1', 'max' => 10],
                    ['name' => 'noteent2', 'label' => 'Note entretien 2', 'max' => 10],
                    ['name' => 'etatrejdoss', 'label' => 'Dossier rejeté', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'etatrecentre', 'label' => 'Recentrée', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'etatretenue', 'label' => 'Retenue', 'type' => 'select', 'options' => 'oui_non', 'max' => 1],
                    ['name' => 'observcomp', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'ref_post', 'label' => 'Référence'],
                    ['name' => 'nompren_post', 'label' => 'Postulant'],
                    ['name' => 'typedem', 'label' => 'Type'],
                    ['name' => 'date_depot', 'label' => 'Dépôt', 'date' => true],
                    ['name' => 'special_post', 'label' => 'Spécialité'],
                    ['name' => 'etatretenue', 'label' => 'Retenue'],
                ],
                'defauts' => ['user_insert' => '__user__'],
                'maj' => ['user_update' => '__user__', 'date_update' => '__now__'],
            ],
        ];
    }
}
