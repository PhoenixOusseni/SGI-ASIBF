<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PARAM_FRAIS_GENRAUX_NEW.
 */
class ParamFraisGenrauxNew extends Model
{
    protected $table = 'param_frais_genraux_new';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'abbrev_mar',
    ];

}
