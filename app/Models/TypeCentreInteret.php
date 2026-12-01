<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TYPE_CENTRE_INTERET.
 */
class TypeCentreInteret extends Model
{
    protected $table = 'type_centre_interet';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_type',
        'libelle_type_ci',
    ];

}
