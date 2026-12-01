<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CLASSES.
 */
class Classes extends Model
{
    protected $table = 'classes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_clas',
        'lib_clas',
    ];

}
