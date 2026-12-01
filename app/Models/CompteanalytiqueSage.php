<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMPTEANALYTIQUE_SAGE.
 */
class CompteanalytiqueSage extends Model
{
    protected $table = 'compteanalytique_sage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ca_num',
        'nomcanum',
    ];

}
