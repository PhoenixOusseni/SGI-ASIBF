<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GRANDECATEGORIE.
 */
class Grandecategorie extends Model
{
    protected $table = 'grandecategorie';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_gcat',
        'glibelle',
    ];

}
