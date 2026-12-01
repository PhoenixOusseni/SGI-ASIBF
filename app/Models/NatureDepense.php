<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NATURE_DEPENSE.
 */
class NatureDepense extends Model
{
    protected $table = 'nature_depense';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_nat',
        'libelle_nat',
        'observations',
    ];

}
