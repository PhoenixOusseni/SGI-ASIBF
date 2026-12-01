<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MAITREOUVRAGE.
 */
class Maitreouvrage extends Model
{
    protected $table = 'maitreouvrage';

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
