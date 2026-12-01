<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CENTRE_INTERET_REGROUPII.
 */
class CentreInteretRegroupii extends Model
{
    protected $table = 'centre_interet_regroupii';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_regroupii',
        'libelle_centre_regroupii',
        'observation',
        'type_centre_int',
    ];

}
