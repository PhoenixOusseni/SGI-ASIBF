<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CENTRE_2.
 */
class Centre2 extends Model
{
    protected $table = 'centre_2';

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
    ];

}
