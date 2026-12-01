<?php

namespace App\Http\Controllers;

use App\Models\Entrees;
use App\Models\EntreesXts;
use App\Models\Familles;
use App\Models\Magasin;
use App\Models\Produits;
use App\Models\Sorties;
use App\Models\SortiesXts;

class GisController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'GIS', 'titre' => 'Stocks', 'route' => 'gis'];
    }

    protected function catalogue(): array
    {
        return [
            'produits' => [
                'label' => 'Produits',
                'model' => Produits::class,
                'cle' => 'code_xts',
                'champs' => [
                    ['name' => 'code_xts', 'label' => 'Code', 'max' => 8, 'required' => true],
                    ['name' => 'design_xts', 'label' => 'Désignation', 'type' => 'textarea', 'required' => true],
                    ['name' => 'unit_xts', 'label' => 'Unité', 'max' => 20],
                    ['name' => 'f_famille', 'label' => 'Famille', 'type' => 'select', 'options' => 'familles', 'max' => 150],
                    ['name' => 'pu_xts', 'label' => 'Prix unitaire', 'type' => 'number'],
                    ['name' => 'min_xts', 'label' => 'Seuil mini', 'type' => 'number'],
                    ['name' => 'max_xts', 'label' => 'Seuil maxi', 'type' => 'number'],
                    ['name' => 'refpiece', 'label' => 'Référence pièce', 'type' => 'select', 'options' => 'pieces', 'max' => 255],
                ],
                'colonnes' => [
                    ['name' => 'code_xts', 'label' => 'Code'],
                    ['name' => 'design_xts', 'label' => 'Désignation'],
                    ['name' => 'unit_xts', 'label' => 'Unité'],
                    ['name' => 'qute_xts', 'label' => 'Stock', 'nombre' => 3],
                    ['name' => 'cmup_xts', 'label' => 'CMUP', 'nombre' => 2],
                    ['name' => 'f_famille', 'label' => 'Famille'],
                ],
                'defauts' => ['qute_xts' => 0, 'cmup_xts' => 0, 'user_prod_insert' => '__user__', 'date_prod_insert' => '__now__'],
            ],
            'magasins' => [
                'label' => 'Magasins',
                'model' => Magasin::class,
                'cle' => 'code_mag',
                'champs' => [
                    ['name' => 'code_mag', 'label' => 'Code', 'max' => 25, 'required' => true],
                    ['name' => 'libelle_mag', 'label' => 'Libellé', 'max' => 255, 'required' => true],
                    ['name' => 'emplacement_mag', 'label' => 'Emplacement', 'max' => 50],
                    ['name' => 'nom_pren_resp_mag', 'label' => 'Responsable', 'max' => 100],
                    ['name' => 'contact_resp_mag', 'label' => 'Contact', 'max' => 20],
                ],
                'colonnes' => [
                    ['name' => 'code_mag', 'label' => 'Code'],
                    ['name' => 'libelle_mag', 'label' => 'Libellé'],
                    ['name' => 'emplacement_mag', 'label' => 'Emplacement'],
                    ['name' => 'nom_pren_resp_mag', 'label' => 'Responsable'],
                ],
            ],
            'familles' => [
                'label' => 'Familles',
                'model' => Familles::class,
                'cle' => 'code_fam',
                'champs' => [
                    ['name' => 'code_fam', 'label' => 'Code', 'max' => 3, 'required' => true],
                    ['name' => 'code_clas', 'label' => 'Classe', 'type' => 'select', 'options' => 'classes', 'max' => 2],
                    ['name' => 'lib_fam', 'label' => 'Libellé', 'max' => 240, 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'code_fam', 'label' => 'Code'],
                    ['name' => 'code_clas', 'label' => 'Classe'],
                    ['name' => 'lib_fam', 'label' => 'Libellé'],
                ],
            ],
            'entrees' => $this->definitionMouvement('Entrées', Entrees::class, EntreesXts::class, [
                'colonne' => 'num_ent',
                'type' => 'entier',
            ], 'num_ent', 'date_ent', 'qute_ent', 'pu_ent', [
                'user_ent_insert' => '__user__',
                'date_ent_insert' => '__now__',
                'type_ent' => 'E',
                'etat_entree' => 'SAISIE',
            ], [
                'user_ent_update' => '__user__',
                'date_ent_update' => '__now__',
            ]),
            'sorties' => $this->definitionMouvement('Sorties', Sorties::class, SortiesXts::class, [
                'colonne' => 'num_sort',
                'type' => 'entier',
            ], 'num_sort', 'date_sort', 'qute_sort', 'pu_sort', [
                'user_sort_insert' => '__user__',
                'date_sort_insert' => '__now__',
                'type_sort' => 'S',
                'etat_sortie' => 'NON_VALIDER',
            ], [
                'user_sort_update' => '__user__',
                'date_sort_update' => '__now__',
            ], -1),
            'situation' => [
                'label' => 'Situation',
                'model' => Produits::class,
                'lecture' => true,
                'champs' => [],
                'colonnes' => [
                    ['name' => 'code_xts', 'label' => 'Code'],
                    ['name' => 'design_xts', 'label' => 'Désignation'],
                    ['name' => 'unit_xts', 'label' => 'Unité'],
                    ['name' => 'qute_xts', 'label' => 'Quantité', 'nombre' => 3],
                    ['name' => 'cmup_xts', 'label' => 'CMUP', 'nombre' => 2],
                    ['name' => 'valeur', 'label' => 'Valeur', 'nombre' => 0, 'calcul' => true],
                ],
            ],
        ];
    }

    /**
     * @param  class-string  $entete
     * @param  class-string  $ligne
     * @param  array{colonne: string, type: string}  $numero
     * @param  array<string, string>  $defauts
     * @param  array<string, string>  $maj
     * @return array<string, mixed>
     */
    private function definitionMouvement(string $label, string $entete, string $ligne, array $numero, string $lien, string $date, string $quantite, string $prix, array $defauts, array $maj, int $sens = 1): array
    {
        $estEntree = $sens > 0;

        return [
            'label' => $label,
            'model' => $entete,
            'numero' => $numero,
            'defauts' => $defauts,
            'maj' => $maj,
            'champs' => $estEntree ? [
                ['name' => 'date_ent', 'label' => 'Date', 'type' => 'date', 'required' => true],
                ['name' => 'magasin', 'label' => 'Magasin', 'type' => 'select', 'options' => 'magasins', 'max' => 25, 'required' => true],
                ['name' => 'matri_fsseur', 'label' => 'Fournisseur', 'type' => 'select', 'options' => 'fournisseurs', 'max' => 25],
                ['name' => 'lib_ent', 'label' => 'Libellé', 'max' => 240, 'required' => true],
                ['name' => 'ref_ent', 'label' => 'Référence', 'max' => 240],
                ['name' => 'numbl_ent', 'label' => 'Bon de livraison', 'max' => 255],
            ] : [
                ['name' => 'date_sort', 'label' => 'Date', 'type' => 'date', 'required' => true],
                ['name' => 'magasin', 'label' => 'Magasin', 'type' => 'select', 'options' => 'magasins', 'max' => 25, 'required' => true],
                ['name' => 'destination', 'label' => 'Destination', 'max' => 20],
                ['name' => 'lib_sort', 'label' => 'Libellé', 'max' => 240, 'required' => true],
                ['name' => 'init_matri_emp', 'label' => 'Initiateur', 'type' => 'select', 'options' => 'agents', 'max' => 25],
                ['name' => 'benef_matri_emp', 'label' => 'Bénéficiaire', 'type' => 'select', 'options' => 'agents', 'max' => 25],
                ['name' => 'num_vehi', 'label' => 'Véhicule', 'type' => 'select', 'options' => 'vehicules', 'max' => 20],
                ['name' => 'observ_sort', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
            ],
            'colonnes' => [
                ['name' => $numero['colonne'], 'label' => 'N°'],
                ['name' => $date, 'label' => 'Date', 'date' => true],
                ['name' => 'magasin', 'label' => 'Magasin'],
                ['name' => $estEntree ? 'lib_ent' : 'lib_sort', 'label' => 'Libellé'],
                ['name' => 'valeur_totale', 'label' => 'Valeur', 'nombre' => 0],
            ],
            'lignes' => [
                'model' => $ligne,
                'lien' => $lien,
                'qte' => $quantite,
                'pu' => $prix,
                'total' => 'valeur_totale',
                'champs' => [
                    ['name' => 'code_xts', 'label' => 'Produit', 'type' => 'select', 'options' => 'produits', 'max' => 8, 'required' => true],
                    ['name' => $quantite, 'label' => 'Quantité', 'type' => 'number', 'positif' => true, 'required' => true],
                    ['name' => $prix, 'label' => 'Prix unitaire', 'type' => 'number'],
                ],
            ],
            'stock' => [
                'cible' => 'produit',
                'sens' => $sens,
                'code' => 'code_xts',
                'qte' => $quantite,
                'pu' => $prix,
                'magasin' => 'magasin',
            ],
        ];
    }
}
