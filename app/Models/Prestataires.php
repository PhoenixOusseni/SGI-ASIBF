<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRESTATAIRES.
 */
class Prestataires extends Model
{
    protected $table = 'prestataires';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_pres',
        'nom_pres',
        'prenom_pres',
        'cnib_pres',
        'datenais_pres',
        'raisonsoc_pres',
        'ifu_pres',
        'regimefisc_pres',
        'type_pres',
        'nivetude_pres',
        'permis_pres',
        'dpermis_pres',
        'nomcontact_pres',
        'telcontact_pres',
        'effectif_pres',
        'adresse_pres',
        'tel_pres',
        'email_pres',
        'situamarti_pres',
        'adjoint_pres',
        'marchepublic_pres',
        'dateexp_pres',
        'etat_pres',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datenais_pres' => 'datetime',
            'dpermis_pres' => 'datetime',
            'effectif_pres' => 'integer',
            'dateexp_pres' => 'datetime',
        ];
    }
}
