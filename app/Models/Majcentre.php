<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MAJCENTRE.
 */
class Majcentre extends Model
{
    protected $table = 'majcentre';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'anccode',
        'libelleanciencode',
        'newcode',
        'libellenewcode',
        'numerood',
    ];

}
