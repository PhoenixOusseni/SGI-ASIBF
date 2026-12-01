<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ASSUREUR.
 */
class Assureur extends Model
{
    protected $table = 'assureur';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'nom_assureur',
        'sigle_assueur',
    ];

}
