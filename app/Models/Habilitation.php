<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.HABILITATION.
 */
class Habilitation extends Model
{
    protected $table = 'habilitation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_hbt',
        'libelle_hbt',
        'nom_module',
    ];

}
