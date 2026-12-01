<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.NUMERO.
 */
class Numero extends Model
{
    protected $table = 'numero';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_four',
        'numfournisseur',
    ];

}
