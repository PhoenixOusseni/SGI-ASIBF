<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NATURE_TRAVAUX_REGROUP.
 */
class NatureTravauxRegroup extends Model
{
    protected $table = 'nature_travaux_regroup';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_trx_regroup',
        'libelle_trx_regroup',
        'observations',
        'code_centre_interet',
    ];

}
