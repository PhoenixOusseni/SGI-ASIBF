<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CENTRE_INTERET.
 */
class CentreInteret extends Model
{
    protected $table = 'centre_interet';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_interet',
        'libelle_centre_int',
        'observation',
        'type_centre_int',
        'code_centre_regroup',
        'type_destination',
        'code_centre_regroupii',
    ];

}
