<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CATEGORIE.
 */
class Categorie extends Model
{
    protected $table = 'categorie';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'libellecategorie',
        'num_gcat',
    ];

}
