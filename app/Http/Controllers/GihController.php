<?php

namespace App\Http\Controllers;

use App\Models\Histotable;
use App\Models\MouchardDotation;
use App\Models\MouchardEntree;
use App\Models\Tprodetat;

class GihController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GIH', 'titre' => 'Historiques', 'route' => 'gih'];
    }

    protected function catalogue(): array
    {
        return [
            'produits' => [
                'label' => 'Produits',
                'model' => Histotable::class,
                'champs' => [
                    ['name' => 'codeprod', 'label' => 'Produit', 'type' => 'select', 'options' => 'produits', 'max' => 50, 'required' => true],
                    ['name' => 'maj_imptemp', 'label' => 'Mise à jour temporaire', 'type' => 'select', 'options' => 'un_zero', 'max' => 2],
                    ['name' => 'dejamaj', 'label' => 'Déjà mis à jour', 'type' => 'select', 'options' => 'un_zero', 'max' => 2],
                    ['name' => 'valid', 'label' => 'Validé', 'type' => 'select', 'options' => 'un_zero', 'max' => 2],
                    ['name' => 'utilisateur', 'label' => 'Utilisateur', 'type' => 'select', 'options' => 'agents', 'max' => 25],
                ],
                'colonnes' => [
                    ['name' => 'codeprod', 'label' => 'Produit'],
                    ['name' => 'maj_imptemp', 'label' => 'Temporaire'],
                    ['name' => 'dejamaj', 'label' => 'Mis à jour'],
                    ['name' => 'valid', 'label' => 'Validé'],
                    ['name' => 'utilisateur', 'label' => 'Utilisateur'],
                ],
                'defauts' => ['maj_imptemp' => '0', 'dejamaj' => '0', 'valid' => '0', 'utilisateur' => '__user__'],
            ],
            'vehicules' => [
                'label' => 'Véhicules',
                'model' => Tprodetat::class,
                'champs' => [
                    ['name' => 'imma_vehi', 'label' => 'Véhicule', 'type' => 'select', 'options' => 'immatriculations', 'max' => 20, 'required' => true],
                    ['name' => 'maj_imptemp', 'label' => 'Mise à jour temporaire', 'type' => 'select', 'options' => 'un_zero', 'max' => 1],
                    ['name' => 'deja_maj', 'label' => 'Déjà mis à jour', 'type' => 'select', 'options' => 'un_zero', 'max' => 1],
                    ['name' => 'valid', 'label' => 'Validé', 'type' => 'select', 'options' => 'un_zero', 'max' => 1],
                    ['name' => 'utilisateur', 'label' => 'Utilisateur', 'type' => 'select', 'options' => 'agents', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'imma_vehi', 'label' => 'Véhicule'],
                    ['name' => 'maj_imptemp', 'label' => 'Temporaire'],
                    ['name' => 'deja_maj', 'label' => 'Mis à jour'],
                    ['name' => 'valid', 'label' => 'Validé'],
                    ['name' => 'utilisateur', 'label' => 'Utilisateur'],
                ],
                'defauts' => ['maj_imptemp' => '0', 'deja_maj' => '0', 'valid' => '0', 'utilisateur' => '__user__'],
            ],
            'entrees' => [
                'label' => 'Entrées de pièces',
                'model' => MouchardEntree::class,
                'champs' => [
                    ['name' => 'numentree', 'label' => 'N° d’entrée', 'max' => 255, 'required' => true],
                    ['name' => 'user_enreg_ent', 'label' => 'Enregistré par', 'type' => 'select', 'options' => 'agents', 'max' => 255],
                    ['name' => 'date_enreg_ent', 'label' => 'Date d’enregistrement', 'type' => 'date'],
                    ['name' => 'user_valid_ent', 'label' => 'Validé par', 'type' => 'select', 'options' => 'agents', 'max' => 255],
                    ['name' => 'date_valid_ent', 'label' => 'Date de validation', 'type' => 'date'],
                ],
                'colonnes' => [
                    ['name' => 'numentree', 'label' => 'Entrée'],
                    ['name' => 'user_enreg_ent', 'label' => 'Enregistré par'],
                    ['name' => 'date_enreg_ent', 'label' => 'Date', 'date' => true],
                    ['name' => 'user_valid_ent', 'label' => 'Validé par'],
                    ['name' => 'date_valid_ent', 'label' => 'Validation', 'date' => true],
                ],
                'defauts' => ['user_enreg_ent' => '__user__', 'date_enreg_ent' => '__now__'],
            ],
            'dotations' => [
                'label' => 'Dotations',
                'model' => MouchardDotation::class,
                'champs' => [
                    ['name' => 'numdotation', 'label' => 'N° de dotation', 'max' => 255, 'required' => true],
                    ['name' => 'user_enreg_dot', 'label' => 'Enregistré par', 'type' => 'select', 'options' => 'agents', 'max' => 255],
                    ['name' => 'date_enreg_dot', 'label' => 'Date d’enregistrement', 'type' => 'date'],
                    ['name' => 'user_valid_dot', 'label' => 'Validé par', 'type' => 'select', 'options' => 'agents', 'max' => 255],
                    ['name' => 'date_valid_dot', 'label' => 'Date de validation', 'type' => 'date'],
                ],
                'colonnes' => [
                    ['name' => 'numdotation', 'label' => 'Dotation'],
                    ['name' => 'user_enreg_dot', 'label' => 'Enregistré par'],
                    ['name' => 'date_enreg_dot', 'label' => 'Date', 'date' => true],
                    ['name' => 'user_valid_dot', 'label' => 'Validé par'],
                    ['name' => 'date_valid_dot', 'label' => 'Validation', 'date' => true],
                ],
                'defauts' => ['user_enreg_dot' => '__user__', 'date_enreg_dot' => '__now__'],
            ],
        ];
    }
}
