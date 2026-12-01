<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TRSDOUANE.
 */
class Trsdouane extends Model
{
    protected $table = 'trsdouane';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_trs',
        'imma_trs',
        'design_trs',
        'type_trs',
    ];

}
