<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ODM_TYPE_TRANS.
 */
class OdmTypeTrans extends Model
{
    protected $table = 'odm_type_trans';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_type_trans',
        'lib_type_trans',
    ];

}
