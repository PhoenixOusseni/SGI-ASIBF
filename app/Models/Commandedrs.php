<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMMANDEDRS.
 */
class Commandedrs extends Model
{
    protected $table = 'commandedrs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numcom_drs',
        'matri_emp',
        'datecom_drs',
        'initiateur_drs',
        'detination_drs',
        'provenance',
        'affectation_drs',
        'valid_drs',
        'etat_drs',
        'demandeur_drs',
        'andebut_drs',
        'anfin_drs',
        'lieucom_drs',
        'obscom_drs',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datecom_drs' => 'datetime',
            'andebut_drs' => 'decimal:4',
            'anfin_drs' => 'decimal:4',
        ];
    }
}
