<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MAJFG.
 */
class Majfg extends Model
{
    protected $table = 'majfg';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numfich',
        'code',
    ];

}
