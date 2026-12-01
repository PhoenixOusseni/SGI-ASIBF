<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ENTREES_XTS.
 */
class EntreesXts extends Model
{
    protected $table = 'entrees_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_ent',
        'code_xts',
        'qute_ent',
        'val_ent',
        'majcmup',
        'coeff',
        'date_ent_insert',
        'date_ent_update',
        'user_ent_insert',
        'user_ent_update',
        'solkartent',
        'maj_ent',
        'observation',
        'pu_ent',
        'codefamille',
        'numseriepneu',
        'codef',
        'numcom_drs',
        'unit_art',
        'qutesuppr_majstock',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_ent' => 'integer',
            'qute_ent' => 'decimal:3',
            'coeff' => 'decimal:3',
            'date_ent_insert' => 'datetime',
            'date_ent_update' => 'datetime',
            'solkartent' => 'integer',
            'pu_ent' => 'decimal:4',
            'codefamille' => 'decimal:4',
            'qutesuppr_majstock' => 'decimal:4',
        ];
    }
}
