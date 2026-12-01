<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PARAM_FRAIS_GENRAUX.
 */
class ParamFraisGenraux extends Model
{
    protected $table = 'param_frais_genraux';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_param',
        'centre_interet',
    ];

}
