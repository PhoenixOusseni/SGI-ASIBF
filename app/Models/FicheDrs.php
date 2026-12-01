<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FICHE_DRS.
 */
class FicheDrs extends Model
{
    protected $table = 'fiche_drs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_drs',
        'init_ref_sect',
        'init_matri_emp',
        'dem_ref_sect',
        'dem_matri_emp',
        'destination',
        'etat_fiche',
        'valeur_totale',
        'exec_matri_emp',
        'dir_matri_emp',
        'mag_matri_emp',
        'tech_matri_emp',
        'contr_matri_emp',
        'chef_sect_matri_emp',
        'livr_matri_emp',
        'perc_matri_emp',
        'date_fiche_drs',
        'ref_mar',
        'num_chan',
        'num_ouvrage',
        'num_vehi',
        'num_site',
        'date_decis_chef_section',
        'date_decis_serv_control',
        'ssection_ref_sect',
        'benef_matri_emp',
        'code_dest',
        'observation',
        'code_mag',
        'code_fiche_feb',
        'code_trx',
        'code_equipe',
        'code_nat',
        'type_commande',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valeur_totale' => 'integer',
            'date_fiche_drs' => 'datetime',
            'num_chan' => 'integer',
            'num_site' => 'integer',
            'date_decis_chef_section' => 'datetime',
            'date_decis_serv_control' => 'datetime',
            'code_dest' => 'integer',
        ];
    }
}
