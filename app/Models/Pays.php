<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PAYS.
 */
class Pays extends Model
{
    protected $table = 'pays';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_pays',
        'nom_pays',
    ];

}
