<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SOUSSECTIONS.
 */
class Soussections extends Model
{
    protected $table = 'soussections';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_soussect',
        'ref_sect',
        'lib_soussect',
    ];

}
