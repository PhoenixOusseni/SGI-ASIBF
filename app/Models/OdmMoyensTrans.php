<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ODM_MOYENS_TRANS.
 */
class OdmMoyensTrans extends Model
{
    protected $table = 'odm_moyens_trans';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_moyens_trans',
        'code_type_trans',
    ];

}
