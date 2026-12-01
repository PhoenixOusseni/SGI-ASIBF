<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NATURE_TRAVAUX.
 */
class NatureTravaux extends Model
{
    protected $table = 'nature_travaux';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_trx',
        'libelle_trx',
        'observations',
        'code_centre_interet',
        'code_trx_regroup',
    ];

}
