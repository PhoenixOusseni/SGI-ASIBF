<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.UNITE.
 */
class Unite extends Model
{
    protected $table = 'unite';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'libelle',
    ];

}
