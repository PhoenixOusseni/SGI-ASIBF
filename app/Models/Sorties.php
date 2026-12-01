<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIES.
 */
class Sorties extends Model
{
    protected $table = 'sorties';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_sort',
        'date_sort',
        'lib_sort',
        'destination',
        'ref_mar',
        'num_chan',
        'num_ouvrage',
        'num_vehi',
        'num_site',
        'code_dest',
        'code_equipe',
        'numbl_sort',
        'date_sort_insert',
        'date_sort_update',
        'user_sort_insert',
        'user_sort_update',
        'type_sort',
        'magasin',
        'validpatron',
        'traitement',
        'init_matri_emp',
        'benef_matri_emp',
        'maj_sort',
        'index_act',
        'regula',
        'bcnib',
        'percep_matri_emp',
        'dateregul',
        'vregul',
        'accordregul',
        'commentregul',
        'periode_sort',
        'observ_sort',
        'code_feb',
        'valeur_totale',
        'chef_sect_matri_emp',
        'date_decis_chef_section',
        'contr_matri_emp',
        'date_decis_serv_control',
        'etat_sortie',
        'init_ref_sect',
        'dem_ref_sect',
        'ssection_ref_sect',
        'dem_matri_emp',
        'code_nat',
        'code_trx',
        'user_sort_valid',
        'date_sort_valid',
        'etat_conf_mag',
        'etat_conf_dir',
        'date_conf_mag',
        'date_conf_dir',
        'user_conf_mag',
        'user_conf_dir',
        'code_centre_interet_ancien',
        'code_centre_regroup',
        'comptabilisen',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sort' => 'integer',
            'date_sort' => 'datetime',
            'num_chan' => 'integer',
            'num_site' => 'integer',
            'code_dest' => 'integer',
            'date_sort_insert' => 'datetime',
            'date_sort_update' => 'datetime',
            'index_act' => 'integer',
            'dateregul' => 'datetime',
            'valeur_totale' => 'integer',
            'date_decis_chef_section' => 'datetime',
            'date_decis_serv_control' => 'datetime',
            'date_sort_valid' => 'datetime',
            'date_conf_mag' => 'datetime',
            'date_conf_dir' => 'datetime',
        ];
    }
}
