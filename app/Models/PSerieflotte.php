<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.P_SERIEFLOTTE.
 */
class PSerieflotte extends Model
{
    protected $table = 'p_serieflotte';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_serie',
        'lib_serie',
        'pays',
    ];

}
