<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NATURE_DEP_VEHICULE.
 */
class NatureDepVehicule extends Model
{
    protected $table = 'nature_dep_vehicule';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_nat',
        'num_vehi',
        'observations',
    ];

}
