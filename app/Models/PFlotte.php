<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.P_FLOTTE.
 */
class PFlotte extends Model
{
    protected $table = 'p_flotte';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_flotte',
        'ref_serie',
        'etat_flotte',
        'util_flotte',
        'utilwha_flotte',
    ];

}
