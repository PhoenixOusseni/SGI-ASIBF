<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.EXOFICHEENGAGEMENT.
 */
class Exoficheengagement extends Model
{
    protected $table = 'exoficheengagement';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'an_exo',
        'etat_exo',
    ];

}
