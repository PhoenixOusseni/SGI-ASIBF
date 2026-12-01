<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TPRODETAT.
 */
class Tprodetat extends Model
{
    protected $table = 'tprodetat';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'imma_vehi',
        'maj_imptemp',
        'deja_maj',
        'valid',
        'utilisateur',
    ];

}
