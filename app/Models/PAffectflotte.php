<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.P_AFFECTFLOTTE.
 */
class PAffectflotte extends Model
{
    protected $table = 'p_affectflotte';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_utilflotte',
        'num_flotte',
        'moisaffect',
        'observ',
        'majutil',
        'supprdot',
    ];

}
