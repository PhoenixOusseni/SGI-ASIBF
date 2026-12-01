<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TEMP_GIPD.
 */
class TempGipd extends Model
{
    protected $table = 'temp_gipd';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_gipd',
        'matri_sgi',
        'nompren_emp',
        'profession',
        'source',
    ];

}
