<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MAJOUVRAGE.
 */
class Majouvrage extends Model
{
    protected $table = 'majouvrage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numouanc',
        'numounew',
    ];

}
