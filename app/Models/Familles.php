<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FAMILLES.
 */
class Familles extends Model
{
    protected $table = 'familles';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_fam',
        'code_clas',
        'lib_fam',
    ];

}
