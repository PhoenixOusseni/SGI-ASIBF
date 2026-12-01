<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COPIE_NT.
 */
class CopieNt extends Model
{
    protected $table = 'copie_nt';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_trx',
        'libelle_trx',
        'observations',
        'code_centre_interet',
        'code_trx_regroup',
    ];

}
