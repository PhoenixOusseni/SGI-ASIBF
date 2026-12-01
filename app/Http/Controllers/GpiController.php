<?php

namespace App\Http\Controllers;

use App\Models\CompteanalytiqueSage;
use App\Models\CompteanalytiqueglobalSage;
use App\Models\CumulCompteAnalitique;
use App\Models\PAnalytique;

class GpiController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GPI', 'titre' => 'Registre d’imputation', 'route' => 'gpi'];
    }

    protected function catalogue(): array
    {
        return [
            'comptes' => [
                'label' => 'Comptes',
                'model' => CompteanalytiqueSage::class,
                'cle' => 'ca_num',
                'champs' => [
                    ['name' => 'ca_num', 'label' => 'Numéro', 'max' => 20, 'required' => true],
                    ['name' => 'nomcanum', 'label' => 'Intitulé', 'max' => 255, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'ca_num', 'label' => 'Numéro'],
                    ['name' => 'nomcanum', 'label' => 'Intitulé'],
                ],
            ],
            'plan' => [
                'label' => 'Plan d’imputation',
                'model' => PAnalytique::class,
                'cle' => 'a_intitule',
                'champs' => [
                    ['name' => 'a_intitule', 'label' => 'Intitulé', 'max' => 35, 'required' => true],
                    ['name' => 'ca_num', 'label' => 'Compte', 'type' => 'select', 'options' => 'comptes', 'max' => 13],
                    ['name' => 'a_rupture01a_nom', 'label' => 'Axe', 'max' => 21],
                    ['name' => 'a_colonne', 'label' => 'Colonne', 'type' => 'number'],
                    ['name' => 'a_imputation', 'label' => 'Imputation', 'type' => 'number'],
                    ['name' => 'a_obligatoire', 'label' => 'Obligatoire', 'type' => 'select', 'options' => 'un_zero'],
                ],
                'colonnes' => [
                    ['name' => 'a_intitule', 'label' => 'Intitulé'],
                    ['name' => 'ca_num', 'label' => 'Compte'],
                    ['name' => 'a_rupture01a_nom', 'label' => 'Axe'],
                    ['name' => 'a_imputation', 'label' => 'Imputation', 'nombre' => 0],
                    ['name' => 'a_obligatoire', 'label' => 'Obligatoire'],
                ],
            ],
            'cumuls' => [
                'label' => 'Cumuls',
                'model' => CumulCompteAnalitique::class,
                'champs' => [
                    ['name' => 'ca_num', 'label' => 'Compte', 'type' => 'select', 'options' => 'comptes', 'max' => 20, 'required' => true],
                    ['name' => 'montant', 'label' => 'Montant', 'type' => 'number', 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'ca_num', 'label' => 'Compte'],
                    ['name' => 'montant', 'label' => 'Montant', 'nombre' => 0],
                ],
            ],
            'globaux' => [
                'label' => 'Cumuls globaux',
                'model' => CompteanalytiqueglobalSage::class,
                'champs' => [
                    ['name' => 'ca_num', 'label' => 'Compte', 'type' => 'select', 'options' => 'comptes', 'max' => 20, 'required' => true],
                    ['name' => 'montant', 'label' => 'Montant', 'type' => 'number', 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'ca_num', 'label' => 'Compte'],
                    ['name' => 'montant', 'label' => 'Montant', 'nombre' => 0],
                ],
            ],
        ];
    }
}
