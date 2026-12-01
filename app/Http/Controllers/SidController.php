<?php

namespace App\Http\Controllers;

use App\Models\CentreInteret;
use App\Models\CentreInteretRegroup;
use App\Models\SidDebourse;
use App\Models\SidFacturation;
use App\Models\Tamarche;

class SidController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'SID', 'titre' => 'Information décisionnelle', 'route' => 'sid'];
    }

    protected function catalogue(): array
    {
        return [
            'facturation' => [
                'label' => 'Facturation',
                'model' => SidFacturation::class,
                'champs' => [
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255, 'required' => true],
                    ['name' => 'abbrev_mar', 'label' => 'Abréviation', 'max' => 255],
                    ['name' => 'intitule_mar', 'label' => 'Intitulé', 'type' => 'textarea', 'max' => 255],
                    ['name' => 'lib_chant', 'label' => 'Chantier', 'max' => 255],
                    ['name' => 'annee_mar', 'label' => 'Année', 'max' => 7],
                    ['name' => 'code_pays', 'label' => 'Pays', 'type' => 'select', 'options' => 'pays', 'max' => 16],
                    ['name' => 'montantht_mar', 'label' => 'Montant HT du marché', 'type' => 'number'],
                    ['name' => 'montantht_facture', 'label' => 'Facturé HT', 'type' => 'number'],
                    ['name' => 'montantht_encaisse', 'label' => 'Encaissé HT', 'type' => 'number'],
                    ['name' => 'taux_execute', 'label' => 'Taux exécuté', 'type' => 'number'],
                    ['name' => 'retenu_garantie', 'label' => 'Retenue de garantie', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'ref_mar', 'label' => 'Marché'],
                    ['name' => 'lib_chant', 'label' => 'Chantier'],
                    ['name' => 'montantht_facture', 'label' => 'Facturé', 'nombre' => 0],
                    ['name' => 'montantht_encaisse', 'label' => 'Encaissé', 'nombre' => 0],
                    ['name' => 'taux_execute', 'label' => 'Taux', 'nombre' => 2],
                ],
            ],
            'debourses' => [
                'label' => 'Déboursés',
                'model' => SidDebourse::class,
                'champs' => [
                    ['name' => 'ref_mar', 'label' => 'Marché', 'type' => 'select', 'options' => 'marches', 'max' => 255, 'required' => true],
                    ['name' => 'abbrev_mar', 'label' => 'Abréviation', 'max' => 255],
                    ['name' => 'intitule_mar', 'label' => 'Intitulé', 'type' => 'textarea', 'max' => 255],
                    ['name' => 'lib_chan', 'label' => 'Chantier', 'max' => 255],
                    ['name' => 'centre_interet', 'label' => 'Centre d’intérêt', 'type' => 'select', 'options' => 'centres', 'max' => 255],
                    ['name' => 'centre_regroup', 'label' => 'Regroupement', 'type' => 'select', 'options' => 'regroupements', 'max' => 255],
                    ['name' => 'typecentre', 'label' => 'Type de centre', 'max' => 255],
                    ['name' => 'somme', 'label' => 'Somme', 'type' => 'number', 'required' => true],
                ],
                'colonnes' => [
                    ['name' => 'ref_mar', 'label' => 'Marché'],
                    ['name' => 'lib_chan', 'label' => 'Chantier'],
                    ['name' => 'centre_interet', 'label' => 'Centre'],
                    ['name' => 'typecentre', 'label' => 'Type'],
                    ['name' => 'somme', 'label' => 'Somme', 'nombre' => 0],
                ],
            ],
            'centres' => [
                'label' => 'Centres d’intérêt',
                'model' => CentreInteret::class,
                'cle' => 'code_centre_interet',
                'champs' => [
                    ['name' => 'code_centre_interet', 'label' => 'Code', 'max' => 20, 'required' => true],
                    ['name' => 'libelle_centre_int', 'label' => 'Libellé', 'type' => 'textarea', 'required' => true],
                    ['name' => 'code_centre_regroup', 'label' => 'Regroupement', 'type' => 'select', 'options' => 'regroupements', 'max' => 20],
                    ['name' => 'type_centre_int', 'label' => 'Type', 'max' => 50],
                    ['name' => 'type_destination', 'label' => 'Destination', 'max' => 100],
                    ['name' => 'observation', 'label' => 'Observation', 'type' => 'textarea'],
                ],
                'colonnes' => [
                    ['name' => 'code_centre_interet', 'label' => 'Code'],
                    ['name' => 'libelle_centre_int', 'label' => 'Libellé'],
                    ['name' => 'type_centre_int', 'label' => 'Type'],
                    ['name' => 'code_centre_regroup', 'label' => 'Regroupement'],
                ],
            ],
            'regroupements' => [
                'label' => 'Regroupements',
                'model' => CentreInteretRegroup::class,
                'cle' => 'code_centre_regroup',
                'champs' => [
                    ['name' => 'code_centre_regroup', 'label' => 'Code', 'max' => 20, 'required' => true],
                    ['name' => 'libelle_centre_regroup', 'label' => 'Libellé', 'type' => 'textarea', 'required' => true],
                    ['name' => 'type_centre_int', 'label' => 'Type', 'max' => 50],
                    ['name' => 'compte_cpt', 'label' => 'Compte', 'type' => 'select', 'options' => 'comptes', 'max' => 20],
                    ['name' => 'observation', 'label' => 'Observation', 'type' => 'textarea'],
                ],
                'colonnes' => [
                    ['name' => 'code_centre_regroup', 'label' => 'Code'],
                    ['name' => 'libelle_centre_regroup', 'label' => 'Libellé'],
                    ['name' => 'type_centre_int', 'label' => 'Type'],
                    ['name' => 'compte_cpt', 'label' => 'Compte'],
                ],
            ],
        ];
    }

    protected function completerEntete(string $ecran, array &$entete): void
    {
        if (in_array($ecran, ['facturation', 'debourses'], true) && trim((string) ($entete['ref_mar'] ?? '')) !== '') {
            $marche = Tamarche::query()->where('ref_mar', $entete['ref_mar'])->first();
            if ($marche !== null) {
                $this->remplir($entete, 'intitule_mar', mb_substr((string) $marche->intitule_mar, 0, 255));
                $this->remplir($entete, 'abbrev_mar', mb_substr((string) $marche->abbrev_mar, 0, 255));
                if ($ecran === 'facturation') {
                    $this->remplir($entete, 'annee_mar', $marche->annee_mar);
                    $this->remplir($entete, 'code_pays', $marche->code_pays);
                    $this->remplir($entete, 'montantht_mar', $marche->montantht_mar);
                }
            }
        }

        if ($ecran === 'debourses' && trim((string) ($entete['centre_interet'] ?? '')) !== '') {
            $centre = CentreInteret::query()->where('code_centre_interet', $entete['centre_interet'])->first();
            if ($centre !== null) {
                $this->remplir($entete, 'centre_regroup', $centre->code_centre_regroup);
                $this->remplir($entete, 'typecentre', $centre->type_centre_int);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $entete
     */
    private function remplir(array &$entete, string $colonne, mixed $valeur): void
    {
        if (! array_key_exists($colonne, $entete) || $entete[$colonne] === null || $entete[$colonne] === '') {
            $entete[$colonne] = $valeur === '' ? null : $valeur;
        }
    }
}
