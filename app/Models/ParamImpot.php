<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PARAM_IMPOT.
 */
class ParamImpot extends Model
{
    protected $table = 'param_impot';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_param',
        'centre_interet',
    ];

}
