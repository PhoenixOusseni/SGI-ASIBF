<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RECETTES.
 */
class Recettes extends Model
{
    protected $table = 'recettes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_recette',
        'nom_prenom',
        'annee',
        'nature',
        'banque',
        'numero_cheque',
        'date_insert',
        'user_insert',
        'telephone',
        'matri_emp',
        'motif',
        'montant',
        'date_modif',
        'user_modif',
        'etat_recette',
        'date_valid',
        'user_valid',
        'num_pc',
        'pays',
        'num_cnib',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_recette' => 'decimal:4',
            'annee' => 'integer',
            'montant' => 'decimal:4',
        ];
    }
}
