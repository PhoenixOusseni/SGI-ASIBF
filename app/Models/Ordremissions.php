<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ORDREMISSIONS.
 */
class Ordremissions extends Model
{
    protected $table = 'ordremissions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numero_od',
        'ref_od',
        'matrisec_od',
        'matriinit_od',
        'matribene_od',
        'datedep_od',
        'destination_od',
        'duree_od',
        'itineraire_od',
        'transport_od',
        'dateinsert_od',
        'ref_mar',
        'refsect_dem',
        'refsect_ben',
        'refsect_aum',
        'numerochrono_od',
        'motif_mission',
        'date_dep_siege',
        'date_ret_theo',
        'date_ret_reel',
        'date_arr_filiale',
        'date_dep_filiale',
        'date_arr_siege',
        'approsec_dep_siege',
        'dateapprosec_dep_siege',
        'approchef_dep_siege',
        'dateapprochef_dep_siege',
        'approadm_arr_filiale',
        'dateapproadm_arr_filiale',
        'approadm_dep_filiale',
        'dateapproadm_dep_filiale',
        'dateapprochef_arr_filiale',
        'approchef_arr_filiale',
        'approsec_arr_filiale',
        'dateapprosec_arr_filiale',
        'approsec_dep_filiale',
        'dateapprosec_dep_filiale',
        'approsec_arr_siege',
        'dateapprosec_arr_siege',
        'approchef_dep_filiale',
        'dateapprochef_dep_filiale',
        'approchef_arr_siege',
        'dateapprochef_arr_siege',
        'situation_od',
        'etat_od',
        'observ',
        'categorie',
        'date_arr_filiale_adm',
        'date_dep_filiale_adm',
        'date_dep_siege_secu',
        'date_arr_filiale_secu',
        'date_dep_filiale_secu',
        'date_arr_siege_secu',
        'num_chantier',
        'num_site',
        'type_mission',
        'date_signature_ag',
        'matri_ctrl',
        'matrigrh',
        'date_signature_ctrl',
        'date_signature_grh',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numero_od' => 'integer',
            'datedep_od' => 'datetime',
            'dateinsert_od' => 'datetime',
            'date_dep_siege' => 'datetime',
            'date_ret_theo' => 'datetime',
            'date_ret_reel' => 'datetime',
            'date_arr_filiale' => 'datetime',
            'date_dep_filiale' => 'datetime',
            'date_arr_siege' => 'datetime',
            'dateapprosec_dep_siege' => 'datetime',
            'dateapprochef_dep_siege' => 'datetime',
            'dateapproadm_arr_filiale' => 'datetime',
            'dateapproadm_dep_filiale' => 'datetime',
            'dateapprochef_arr_filiale' => 'datetime',
            'dateapprosec_arr_filiale' => 'datetime',
            'dateapprosec_dep_filiale' => 'datetime',
            'dateapprosec_arr_siege' => 'datetime',
            'dateapprochef_dep_filiale' => 'datetime',
            'dateapprochef_arr_siege' => 'datetime',
            'date_arr_filiale_adm' => 'datetime',
            'date_dep_filiale_adm' => 'datetime',
            'date_dep_siege_secu' => 'datetime',
            'date_arr_filiale_secu' => 'datetime',
            'date_dep_filiale_secu' => 'datetime',
            'date_arr_siege_secu' => 'datetime',
            'num_chantier' => 'decimal:4',
            'num_site' => 'decimal:4',
            'date_signature_ag' => 'datetime',
        ];
    }
}
