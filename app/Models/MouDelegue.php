<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOU_DELEGUE.
 */
class MouDelegue extends Model
{
    protected $table = 'mou_delegue';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_mou',
        'nom_mou',
        'adr_mou',
        'tel_mou',
    ];

}
