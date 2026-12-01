<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.REGLEMENTS_ODM.
 */
class ReglementsOdm extends Model
{
    protected $table = 'reglements_odm';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_reglement',
        'mois',
        'date_debut',
        'date_fin',
        'etat_reglement',
        'num_fe',
        'numero_odm',
        'date_valid_cpt',
        'date_valid_chef_section',
        'date_valid_chef_sec',
        'date_valid_adm',
        'date_percep',
        'matri_chef_section',
        'matri_chef_sec',
        'matri_adm',
        'afficher',
        'dernier',
        'num_mois',
        'nb_jours',
        'matri_compta',
        'montant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_reglement' => 'decimal:4',
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'date_valid_cpt' => 'datetime',
            'date_valid_chef_section' => 'datetime',
            'date_valid_chef_sec' => 'datetime',
            'date_valid_adm' => 'datetime',
            'date_percep' => 'datetime',
            'dernier' => 'integer',
            'num_mois' => 'integer',
            'nb_jours' => 'decimal:4',
            'montant' => 'integer',
        ];
    }
}
