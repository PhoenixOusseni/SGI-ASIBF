<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PARAM_CENTRE_GARAGE_INCLU.
 */
class ParamCentreGarageInclu extends Model
{
    protected $table = 'param_centre_garage_inclu';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_regroup',
        'libelle_centre_regroup',
    ];

}
