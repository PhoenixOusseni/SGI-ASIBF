<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.VALRRECUP.
 */
class Valrrecup extends Model
{
    protected $table = 'valrrecup';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_interet',
        'type_centre_int',
    ];

}
