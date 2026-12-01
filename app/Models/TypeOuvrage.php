<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TYPE_OUVRAGE.
 */
class TypeOuvrage extends Model
{
    protected $table = 'type_ouvrage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_type',
        'lib_ouvrage',
    ];

}
