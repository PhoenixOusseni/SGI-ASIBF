<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CONTENEURS_PRODUIT.
 */
class ConteneursProduit extends Model
{
    protected $table = 'conteneurs_produit';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_conteneur',
        'code_xts',
        'quantite_livre',
        'designation',
        'unite',
        'code_cont_prod',
        'valeur_ml',
        'nbre_joint',
        'nbre_pate',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_conteneur' => 'decimal:0',
            'quantite_livre' => 'decimal:3',
            'code_cont_prod' => 'decimal:0',
            'valeur_ml' => 'decimal:0',
            'nbre_joint' => 'integer',
            'nbre_pate' => 'integer',
        ];
    }
}
