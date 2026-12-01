<?php

namespace App\Http\Controllers;

use App\Models\GipdCategories;
use App\Models\GipdDotations;
use App\Models\GipdDotationXts;
use App\Models\GipdEntrees;
use App\Models\GipdEntreesXts;
use App\Models\GipdInterventions;
use App\Models\GipdPieces;
use App\Models\Vehicules;

class GipdController extends MaterielController
{
    /**
     * @param  array<string, mixed>  $entete
     */
    protected function completerEntete(string $ecran, array &$entete): void
    {
        if ($ecran !== 'dotations') {
            return;
        }

        if (empty($entete['num_vehi'])) {
            $entete['imma_vehi'] = null;

            return;
        }

        $vehicule = Vehicules::query()->where('num_vehi', $entete['num_vehi'])->first();
        $entete['imma_vehi'] = $vehicule ? mb_substr((string) $vehicule->imma_vehi, 0, 20) : null;
    }

    protected function identite(): array
    {
        return ['code' => 'GIPD', 'titre' => 'Pièces détachées', 'route' => 'gipd'];
    }

    protected function catalogue(): array
    {
        return [
            'pieces' => [
                'label' => 'Pièces',
                'model' => GipdPieces::class,
                'cle' => 'referencepiece',
                'champs' => [
                    ['name' => 'referencepiece', 'label' => 'Référence', 'max' => 255, 'required' => true],
                    ['name' => 'descriptionpiece', 'label' => 'Description', 'max' => 255, 'required' => true],
                    ['name' => 'unite', 'label' => 'Unité', 'max' => 50],
                    ['name' => 'num_cat', 'label' => 'Catégorie', 'type' => 'select', 'options' => 'categories', 'max' => 15],
                    ['name' => 'prixpiece', 'label' => 'Prix', 'type' => 'number'],
                    ['name' => 'stockalerte', 'label' => 'Seuil d’alerte', 'type' => 'number'],
                    ['name' => 'marquepiece', 'label' => 'Marque', 'max' => 255],
                    ['name' => 'active', 'label' => 'État', 'type' => 'select', 'options' => 'actif'],
                ],
                'colonnes' => [
                    ['name' => 'referencepiece', 'label' => 'Référence'],
                    ['name' => 'descriptionpiece', 'label' => 'Description'],
                    ['name' => 'unite', 'label' => 'Unité'],
                    ['name' => 'qttepiece', 'label' => 'Stock', 'nombre' => 2],
                    ['name' => 'prixpiece', 'label' => 'Prix', 'nombre' => 0],
                    ['name' => 'num_cat', 'label' => 'Catégorie'],
                ],
                'defauts' => ['qttepiece' => 0, 'active' => 1],
            ],
            'categories' => [
                'label' => 'Catégories',
                'model' => GipdCategories::class,
                'champs' => [
                    ['name' => 'num_gcat', 'label' => 'Code', 'max' => 60, 'required' => true],
                    ['name' => 'libellecategorie', 'label' => 'Libellé', 'max' => 255, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'num_gcat', 'label' => 'Code'],
                    ['name' => 'libellecategorie', 'label' => 'Libellé'],
                ],
            ],
            'entrees' => [
                'label' => 'Entrées',
                'model' => GipdEntrees::class,
                'numero' => ['colonne' => 'numentree', 'type' => 'code', 'prefixe' => 'PE'],
                'defauts' => ['user_ent' => '__user__', 'matri_emp' => '__user__'],
                'champs' => [
                    ['name' => 'dateentree', 'label' => 'Date', 'type' => 'date', 'required' => true],
                    ['name' => 'numfournisseur', 'label' => 'Fournisseur', 'type' => 'select', 'options' => 'fournisseur', 'max' => 255],
                    ['name' => 'facture', 'label' => 'Facture', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'numentree', 'label' => 'N°'],
                    ['name' => 'dateentree', 'label' => 'Date', 'date' => true],
                    ['name' => 'numfournisseur', 'label' => 'Fournisseur'],
                    ['name' => 'facture', 'label' => 'Facture'],
                    ['name' => 'val_ent', 'label' => 'Valeur', 'nombre' => 0],
                ],
                'lignes' => [
                    'model' => GipdEntreesXts::class,
                    'lien' => 'numentree',
                    'qte' => 'qute_ent',
                    'pu' => 'pu_ent',
                    'total' => 'val_ent',
                    'champs' => [
                        ['name' => 'referencepiece', 'label' => 'Pièce', 'type' => 'select', 'options' => 'pieces', 'required' => true],
                        ['name' => 'qute_ent', 'label' => 'Quantité', 'type' => 'number', 'positif' => true, 'required' => true],
                        ['name' => 'pu_ent', 'label' => 'Prix unitaire', 'type' => 'number'],
                    ],
                ],
                'stock' => ['cible' => 'piece', 'code' => 'referencepiece', 'qte' => 'qute_ent', 'pu' => 'pu_ent', 'magasin' => ''],
            ],
            'dotations' => [
                'label' => 'Dotations',
                'model' => GipdDotations::class,
                'numero' => ['colonne' => 'numdotation', 'type' => 'code', 'prefixe' => 'PD'],
                'defauts' => ['user_dot' => '__user__', 'matri_emp' => '__user__'],
                'champs' => [
                    ['name' => 'datedotation', 'label' => 'Date', 'type' => 'date', 'required' => true],
                    ['name' => 'num_vehi', 'label' => 'Véhicule', 'type' => 'select', 'options' => 'vehicules', 'max' => 20],
                    ['name' => 'type_dot', 'label' => 'Type', 'max' => 150],
                    ['name' => 'observ_dot', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'numdotation', 'label' => 'N°'],
                    ['name' => 'datedotation', 'label' => 'Date', 'date' => true],
                    ['name' => 'imma_vehi', 'label' => 'Véhicule'],
                    ['name' => 'type_dot', 'label' => 'Type'],
                    ['name' => 'val_dot', 'label' => 'Valeur', 'nombre' => 0],
                ],
                'lignes' => [
                    'model' => GipdDotationXts::class,
                    'lien' => 'numdotation',
                    'qte' => 'nbrepiece',
                    'pu' => 'pu_dot',
                    'total' => 'val_dot',
                    'champs' => [
                        ['name' => 'referencepiece', 'label' => 'Pièce', 'type' => 'select', 'options' => 'pieces', 'required' => true],
                        ['name' => 'nbrepiece', 'label' => 'Quantité', 'type' => 'number', 'positif' => true, 'required' => true],
                        ['name' => 'pu_dot', 'label' => 'Prix unitaire', 'type' => 'number'],
                    ],
                ],
                'stock' => ['cible' => 'piece', 'sens' => -1, 'code' => 'referencepiece', 'qte' => 'nbrepiece', 'pu' => 'pu_dot', 'magasin' => ''],
            ],
            'interventions' => [
                'label' => 'Interventions',
                'model' => GipdInterventions::class,
                'numero' => ['colonne' => 'num_inter', 'type' => 'code', 'prefixe' => 'PI'],
                'defauts' => ['matri_userinsert' => '__user__', 'dateinsert' => '__now__', 'statut_intervention' => 'SAISIE'],
                'champs' => [
                    ['name' => 'num_vehi', 'label' => 'Véhicule', 'type' => 'select', 'options' => 'vehicules', 'max' => 50, 'required' => true],
                    ['name' => 'description_panne', 'label' => 'Panne', 'max' => 255, 'required' => true],
                    ['name' => 'date_declaration', 'label' => 'Déclaration', 'type' => 'date', 'required' => true],
                    ['name' => 'matri_declarant', 'label' => 'Déclarant', 'type' => 'select', 'options' => 'agents', 'max' => 25],
                    ['name' => 'matri_mecanicien', 'label' => 'Mécanicien', 'type' => 'select', 'options' => 'agents', 'max' => 25],
                    ['name' => 'statut_intervention', 'label' => 'Statut', 'type' => 'select', 'options' => 'statut_inter', 'max' => 50],
                    ['name' => 'priorite_intervention', 'label' => 'Priorité', 'max' => 50],
                    ['name' => 'montant_prestation', 'label' => 'Montant prestation', 'type' => 'number'],
                    ['name' => 'montant_pieces', 'label' => 'Montant pièces', 'type' => 'number'],
                    ['name' => 'observation', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'num_inter', 'label' => 'N°'],
                    ['name' => 'date_declaration', 'label' => 'Date', 'date' => true],
                    ['name' => 'num_vehi', 'label' => 'Véhicule'],
                    ['name' => 'description_panne', 'label' => 'Panne'],
                    ['name' => 'statut_intervention', 'label' => 'Statut'],
                ],
            ],
        ];
    }
}
