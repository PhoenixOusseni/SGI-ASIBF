<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.P_ANALYTIQUE.
 */
class PAnalytique extends Model
{
    protected $table = 'p_analytique';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'a_intitule',
        'a_rupture01a_nom',
        'a_rupture01a_lg',
        'a_rupture01a_type',
        'a_rupture02a_nom',
        'a_rupture02a_lg',
        'a_rupture02a_type',
        'a_rupture03a_nom',
        'a_rupture03a_lg',
        'a_rupture03a_type',
        'a_rupture04a_nom',
        'a_rupture04a_lg',
        'a_rupture04a_type',
        'a_rupture05a_nom',
        'a_rupture05a_lg',
        'a_rupture05a_type',
        'a_rupture06a_nom',
        'a_rupture06a_lg',
        'a_rupture06a_type',
        'ca_num',
        'a_colonne',
        'a_imputation',
        'a_obligatoire',
        'cbindice',
        'cbmarq',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'a_rupture01a_lg' => 'decimal:0',
            'a_rupture01a_type' => 'decimal:0',
            'a_rupture02a_lg' => 'decimal:0',
            'a_rupture02a_type' => 'decimal:0',
            'a_rupture03a_lg' => 'decimal:0',
            'a_rupture03a_type' => 'decimal:0',
            'a_rupture04a_lg' => 'decimal:0',
            'a_rupture04a_type' => 'decimal:0',
            'a_rupture05a_lg' => 'decimal:0',
            'a_rupture05a_type' => 'decimal:0',
            'a_rupture06a_lg' => 'decimal:0',
            'a_rupture06a_type' => 'decimal:0',
            'a_colonne' => 'decimal:0',
            'a_imputation' => 'decimal:0',
            'a_obligatoire' => 'decimal:0',
            'cbindice' => 'decimal:0',
            'cbmarq' => 'decimal:0',
        ];
    }
}
