<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FICHE_ENGAGEMENTS.
 */
class FicheEngagements extends Model
{
    protected $table = 'fiche_engagements';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_fich',
        'date_fich',
        'nat_fich',
        'recu_fich',
        'nomaff_fich',
        'affect_fich',
        'percep_fich',
        'montant_fich',
        'datepercep_fich',
        'datejustif_fich',
        'mreliquat_fich',
        'mrembours_fich',
        'descripti_fich',
        'dateliq_fich',
        'neant',
        'vdecaiss',
        'vjustif',
        'vliquid',
        'valdecaiss',
        'valjustif',
        'valliquid',
        'vreliquat',
        'vremb',
        'vneant',
        'matriinit_fich',
        'dateinsert_fich',
        'userinsert_fich',
        'modif_fich',
        'userdecaiss',
        'userdecaissdate',
        'userjustif',
        'userjustifdate',
        'userliquid',
        'userliquiddate',
        'sectionben_fich',
        'nomequipe_fich',
        'periode_fich',
        'destifinal_fich',
        'matriben_fich',
        'sectiondem_fich',
        'destination_fich',
        'sectioninit_fich',
        'dem_fich',
        'matridem_fich',
        'numdef_fich',
        'pays_fich',
        'ref_mar',
        'num_chan',
        'num_ouvrage',
        'num_vehi',
        'num_site',
        'code_destination',
        'init_fich',
        'matri_emp',
        'type_destination',
        'numero_equip',
        'etat_fiche',
        'chef_sect_matri_emp',
        'control_matri_emp',
        'compta_matri_emp',
        'date_decis_chef_section',
        'approb_chef_section',
        'approb_compta',
        'approb_controle',
        'date_decis_control',
        'date_decis_compta',
        'observation',
        'code_fiche_feb',
        'code_fsseur',
        'mt_reel_fich',
        'imprime',
        'chefinsert_fich',
        'dateinschef_fich',
        'dateinsctrl_fich',
        'dateinscompta_fich',
        'ctrlinsert_fich',
        'comptainsert_fich',
        'code_nat',
        'code_trx',
        'num_per',
        'magasin',
        'index_act',
        'index_prec',
        'matri_percep',
        'ref_decl',
        'centre_douane',
        'code_centre_interet_ancien',
        'code_centre_regroup',
        'anneedep_fich',
        'ref_odm',
        'date_temps',
        'date_decis_chef_section_temps',
        'date_decis_compta_temps',
        'date_decis_control_temps',
        'date_ctrl_prix',
        'matri_ctrl_prix',
        'datesignature_fich',
        'vsignature',
        'userinsert_signature',
        'dateinsert_signature',
        'banque',
        'num_cheque',
        'numproform_fich',
        'dateproform_fich',
        'etatmajfe',
        'porteur_cheque',
        'tel_porteur_cheque',
        'num_piece_caisse',
        'tva',
        'retenue',
        'newrefmar',
        'newnunchan',
        'newnumsite',
        'comptabilise',
        'budget_fe',
        'numerofacture_fich',
        'datefacture_fich',
        'type_facture',
        'sys_c00116_24101013:54:24$',
        'sys_c00118_24101014:03:47$',
        'sys_c00119_24101015:54:04$',
        'sys_c00117_24101014:01:30$',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_fich' => 'datetime',
            'montant_fich' => 'decimal:3',
            'datepercep_fich' => 'datetime',
            'datejustif_fich' => 'datetime',
            'mreliquat_fich' => 'integer',
            'mrembours_fich' => 'integer',
            'dateliq_fich' => 'datetime',
            'neant' => 'integer',
            'dateinsert_fich' => 'datetime',
            'userdecaissdate' => 'datetime',
            'userjustifdate' => 'datetime',
            'userliquiddate' => 'datetime',
            'num_chan' => 'integer',
            'code_destination' => 'integer',
            'numero_equip' => 'integer',
            'date_decis_chef_section' => 'datetime',
            'date_decis_control' => 'datetime',
            'date_decis_compta' => 'datetime',
            'mt_reel_fich' => 'decimal:3',
            'dateinschef_fich' => 'datetime',
            'dateinsctrl_fich' => 'datetime',
            'dateinscompta_fich' => 'datetime',
            'index_act' => 'integer',
            'index_prec' => 'integer',
            'datesignature_fich' => 'datetime',
            'dateinsert_signature' => 'datetime',
            'dateproform_fich' => 'datetime',
            'num_piece_caisse' => 'decimal:4',
            'tva' => 'decimal:4',
            'retenue' => 'decimal:4',
            'newnunchan' => 'integer',
            'datefacture_fich' => 'datetime',
        ];
    }

    public function lignes()
    {
        return $this->hasMany(DetailFicheEng::class, 'num_fich', 'num_fich');
    }

    public function besoin()
    {
        return $this->belongsTo(FicheBesoins::class, 'code_fiche_feb', 'code_fiche');
    }
}
