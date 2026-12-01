<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GARAGE.
 */
class Garage extends Model
{
    protected $table = 'garage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'libelle',
        'sigle',
        'nom_responsable',
        'contact',
    ];

}
