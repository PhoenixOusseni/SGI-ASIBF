<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_INTERVENTIONS.
 */
class GipdInterventions extends Model
{
    protected $table = 'gipd_interventions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_inter',
        'num_vehi',
        'description_panne',
        'date_declaration',
        'matri_declarant',
        'date_debut_inter',
        'date_fin_inter',
        'matri_ctrl_sortie',
        'matri_mecanicien',
        'matri_userinsert',
        'dateinsert',
        'num_type_inter',
        'statut_intervention',
        'priorite_intervention',
        'observation',
        'index_actuel_veh',
        'constat_garage',
        'taches_effectues',
        'montant_prestation',
        'montant_pieces',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_declaration' => 'datetime',
            'date_debut_inter' => 'datetime',
            'date_fin_inter' => 'datetime',
            'dateinsert' => 'datetime',
            'index_actuel_veh' => 'decimal:4',
            'montant_prestation' => 'decimal:4',
            'montant_pieces' => 'decimal:4',
        ];
    }
}
