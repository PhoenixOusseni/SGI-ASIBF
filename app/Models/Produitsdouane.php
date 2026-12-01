<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITSDOUANE.
 */
class Produitsdouane extends Model
{
    protected $table = 'produitsdouane';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'design_xts',
        'unit_xts',
    ];

}
