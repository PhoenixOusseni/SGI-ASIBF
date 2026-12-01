<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RATIO_MATERIEL.
 */
class RatioMateriel extends Model
{
    protected $table = 'ratio_materiel';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_ratio',
        'annee',
        'mois',
        'ref_marche',
        'abrev_marche',
        'valeur_ratio',
        'valeur_cmp',
        'valeur_nme',
        'valeur_cout',
        'valeur_sum_cmp',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_ratio' => 'decimal:0',
            'annee' => 'integer',
            'valeur_ratio' => 'decimal:4',
            'valeur_cmp' => 'integer',
            'valeur_nme' => 'integer',
            'valeur_cout' => 'integer',
            'valeur_sum_cmp' => 'integer',
        ];
    }
}
