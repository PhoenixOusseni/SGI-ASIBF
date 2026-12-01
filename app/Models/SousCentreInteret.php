<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SOUS_CENTRE_INTERET.
 */
class SousCentreInteret extends Model
{
    protected $table = 'sous_centre_interet';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_scentre_interet',
        'libelle_centre_int',
        'observation',
        'code_centre_interet',
    ];

}
