<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SSOUSSECTIONS.
 */
class Ssoussections extends Model
{
    protected $table = 'ssoussections';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_soussect',
        'sou_ref_soussect',
        'lib_soussect',
    ];

}
