<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.HISTOTABLE.
 */
class Histotable extends Model
{
    protected $table = 'histotable';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'codeprod',
        'maj_imptemp',
        'dejamaj',
        'valid',
        'utilisateur',
    ];

}
