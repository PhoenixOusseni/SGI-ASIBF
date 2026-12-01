<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SSOUS_CENTRE_INTERET.
 */
class SsousCentreInteret extends Model
{
    protected $table = 'ssous_centre_interet';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_sscentre_interet',
        'libelle_centre_int',
        'observation',
        'code_scentre_interet',
    ];

}
