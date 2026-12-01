<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PARAM_CENTRE_EXCLU.
 */
class ParamCentreExclu extends Model
{
    protected $table = 'param_centre_exclu';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_regroup',
        'libelle_centre_regroup',
    ];

}
