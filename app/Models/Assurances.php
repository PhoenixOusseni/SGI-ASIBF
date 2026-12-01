<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ASSURANCES.
 */
class Assurances extends Model
{
    protected $table = 'assurances';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_police_assurance',
        'date_effet',
        'date_echeance',
        'destination',
        'ville',
        'etat_alert',
        'etat_conf',
        'observation',
        'montant',
        'etat_assu',
        'id_user',
        'num_vehi',
        'num_marche',
        'matri_emp',
        'matri_fsseur',
        'num_type',
        'update_user',
        'update_date',
        'rupture_user',
        'rupture_date',
        'is_active',
        'date_insert',
        'user_validate',
        'validate_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_effet' => 'datetime',
            'date_echeance' => 'datetime',
            'montant' => 'decimal:4',
            'num_type' => 'decimal:0',
            'update_date' => 'datetime',
            'rupture_date' => 'datetime',
            'date_insert' => 'datetime',
            'validate_date' => 'datetime',
        ];
    }
}
