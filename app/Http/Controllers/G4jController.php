<?php

namespace App\Http\Controllers;

use App\Models\Equipes;
use App\Models\FichePointage;
use App\Models\Journalier;
use App\Models\Periode;
use App\Models\Personnels;
use App\Models\Pointages;
use Illuminate\Database\Eloquent\Model;

class G4jController extends MaterielController
{
    protected function identite(): array
    {
        return ['code' => 'G4J', 'titre' => 'Journaliers', 'route' => 'g4j'];
    }

    protected function catalogue(): array
    {
        return [
            'journaliers' => [
                'label' => 'Journaliers',
                'model' => Journalier::class,
                'cle' => 'num_jour',
                'champs' => [
                    ['name' => 'num_jour', 'label' => 'Matricule', 'max' => 25, 'required' => true],
                    ['name' => 'nom_jour', 'label' => 'Nom', 'max' => 255, 'required' => true],
                    ['name' => 'prenom_jour', 'label' => 'Prénom', 'max' => 255, 'required' => true],
                    ['name' => 'profession_jour', 'label' => 'Profession', 'max' => 255],
                    ['name' => 'cnib_jour', 'label' => 'CNIB', 'max' => 255],
                    ['name' => 'tel_jour', 'label' => 'Téléphone', 'max' => 30],
                    ['name' => 'num_cpteemp', 'label' => 'Compte', 'max' => 13],
                    ['name' => 'dispo_emp', 'label' => 'Disponible', 'type' => 'select', 'options' => 'un_zero'],
                ],
                'colonnes' => [
                    ['name' => 'num_jour', 'label' => 'Matricule'],
                    ['name' => 'nom_jour', 'label' => 'Nom'],
                    ['name' => 'prenom_jour', 'label' => 'Prénom'],
                    ['name' => 'profession_jour', 'label' => 'Profession'],
                    ['name' => 'tel_jour', 'label' => 'Téléphone'],
                    ['name' => 'dispo_emp', 'label' => 'Dispo'],
                ],
                'defauts' => ['dispo_emp' => '1'],
            ],
            'equipes' => [
                'label' => 'Équipes',
                'model' => Equipes::class,
                'numero' => ['colonne' => 'numeq', 'type' => 'entier'],
                'champs' => [
                    ['name' => 'nom_eq', 'label' => 'Nom de l’équipe', 'type' => 'textarea', 'required' => true],
                    ['name' => 'matri_chefeq', 'label' => 'Chef d’équipe', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                    ['name' => 'matri_adjeq', 'label' => 'Adjoint', 'type' => 'select', 'options' => 'agents', 'max' => 30],
                    ['name' => 'section_eq', 'label' => 'Section', 'type' => 'select', 'options' => 'sections', 'max' => 240],
                    ['name' => 'observations', 'label' => 'Observation', 'type' => 'textarea', 'max' => 255],
                    ['name' => 'desactive', 'label' => 'Désactivée', 'type' => 'select', 'options' => 'un_zero'],
                ],
                'colonnes' => [
                    ['name' => 'numeq', 'label' => 'N°'],
                    ['name' => 'nom_eq', 'label' => 'Équipe'],
                    ['name' => 'nom_chefeq', 'label' => 'Chef'],
                    ['name' => 'section_eq', 'label' => 'Section'],
                    ['name' => 'desactive', 'label' => 'Désactivée'],
                ],
                'defauts' => ['desactive' => '0'],
            ],
            'periodes' => [
                'label' => 'Périodes',
                'model' => Periode::class,
                'cle' => 'num_per',
                'champs' => [
                    ['name' => 'num_per', 'label' => 'Code', 'max' => 12, 'required' => true],
                    ['name' => 'date_dper', 'label' => 'Début', 'type' => 'date', 'required' => true],
                    ['name' => 'date_fper', 'label' => 'Fin', 'type' => 'date', 'required' => true],
                    ['name' => 'duree_per', 'label' => 'Durée (jours)', 'type' => 'number'],
                ],
                'colonnes' => [
                    ['name' => 'num_per', 'label' => 'Code'],
                    ['name' => 'date_dper', 'label' => 'Début', 'date' => true],
                    ['name' => 'date_fper', 'label' => 'Fin', 'date' => true],
                    ['name' => 'duree_per', 'label' => 'Durée', 'nombre' => 0],
                ],
            ],
            'pointages' => [
                'label' => 'Pointages',
                'model' => FichePointage::class,
                'numero' => ['colonne' => 'num_pointage', 'type' => 'code', 'prefixe' => 'PT'],
                'champs' => [
                    ['name' => 'date_fiche', 'label' => 'Date', 'type' => 'date', 'required' => true],
                    ['name' => 'libelle_pointage', 'label' => 'Libellé', 'max' => 160, 'required' => true],
                    ['name' => 'num_per', 'label' => 'Période', 'type' => 'select', 'options' => 'periodes', 'max' => 12, 'required' => true],
                    ['name' => 'numeq', 'label' => 'Équipe', 'type' => 'select', 'options' => 'equipes'],
                    ['name' => 'obser_fiche', 'label' => 'Observation', 'type' => 'textarea', 'max' => 250],
                ],
                'colonnes' => [
                    ['name' => 'num_pointage', 'label' => 'N°'],
                    ['name' => 'date_fiche', 'label' => 'Date', 'date' => true],
                    ['name' => 'libelle_pointage', 'label' => 'Libellé'],
                    ['name' => 'num_per', 'label' => 'Période'],
                    ['name' => 'valeur_total', 'label' => 'Valeur', 'nombre' => 0],
                ],
                'defauts' => ['user_sort_insert' => '__user__', 'date_sort_insert' => '__now__'],
                'lignes' => [
                    'model' => Pointages::class,
                    'lien' => 'num_pointage',
                    'qte' => 'nb_jour',
                    'pu' => 'salaire',
                    'total' => 'valeur_total',
                    'champs' => [
                        ['name' => 'num_jour', 'label' => 'Journalier', 'type' => 'select', 'options' => 'journaliers', 'max' => 25, 'required' => true],
                        ['name' => 'nb_jour', 'label' => 'Jours', 'type' => 'number', 'positif' => true, 'required' => true],
                        ['name' => 'salaire', 'label' => 'Salaire', 'type' => 'number'],
                        ['name' => 'retenu', 'label' => 'Retenue', 'type' => 'number'],
                    ],
                ],
            ],
        ];
    }

    protected function completerEntete(string $ecran, array &$entete): void
    {
        if ($ecran !== 'equipes') {
            return;
        }

        $this->copierAgent($entete, 'matri_chefeq', 'nom_chefeq', 'prenom_chefeq', 80, null);
        $this->copierAgent($entete, 'matri_adjeq', 'nom_adjeq', 'prenom_adjeq', 80, 50);
    }

    protected function ecrireLignes(array $definition, Model $fiche, array $lignes): void
    {
        if (($definition['lignes']['model'] ?? null) === Pointages::class) {
            foreach ($lignes as &$ligne) {
                $brut = (float) ($ligne['nb_jour'] ?? 0) * (float) ($ligne['salaire'] ?? 0);
                $ligne['netapayer'] = (int) round($brut - (float) ($ligne['retenu'] ?? 0));
            }
            unset($ligne);
        }

        parent::ecrireLignes($definition, $fiche, $lignes);
    }

    /**
     * @param  array<string, mixed>  $entete
     */
    private function copierAgent(array &$entete, string $matricule, string $nom, string $prenom, ?int $maxNom, ?int $maxPrenom): void
    {
        $code = trim((string) ($entete[$matricule] ?? ''));
        $agent = $code === '' ? null : Personnels::query()->where('matri_emp', $code)->first();
        $entete[$nom] = $agent ? $this->couper((string) $agent->nom_emp, $maxNom) : null;
        $entete[$prenom] = $agent ? $this->couper((string) $agent->prenom_emp, $maxPrenom) : null;
    }

    private function couper(string $valeur, ?int $longueur): string
    {
        $valeur = trim($valeur);

        return $longueur === null ? $valeur : mb_substr($valeur, 0, $longueur);
    }
}
