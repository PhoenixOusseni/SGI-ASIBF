<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NUM_FE_CHANGE.
 */
class NumFeChange extends Model
{
    protected $table = 'num_fe_change';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_fich',
        'new_num_fiche',
    ];

}
