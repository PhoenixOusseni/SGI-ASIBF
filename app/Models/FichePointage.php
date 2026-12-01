<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FICHE_POINTAGE.
 */
class FichePointage extends Model
{
    protected $table = 'fiche_pointage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_pointage',
        'num_per',
        'numeq',
        'libelle_pointage',
        'date_fiche',
        'obser_fiche',
        'valeur_total',
        'date_sort_insert',
        'user_sort_insert',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numeq' => 'integer',
            'date_fiche' => 'datetime',
            'valeur_total' => 'integer',
            'date_sort_insert' => 'datetime',
        ];
    }
}
