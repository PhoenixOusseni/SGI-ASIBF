<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.JOURNALIER.
 */
class Journalier extends Model
{
    protected $table = 'journalier';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_jour',
        'nom_jour',
        'prenom_jour',
        'profession_jour',
        'cnib_jour',
        'tel_jour',
        'dispo_emp',
        'num_cpteemp',
    ];

}
