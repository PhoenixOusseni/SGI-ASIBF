<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.REP_TYPE_PANNES.
 */
class RepTypePannes extends Model
{
    protected $table = 'rep_type_pannes';

    public $timestamps = false;

    public $incrementing = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lib_type_panne',
    ];

}
