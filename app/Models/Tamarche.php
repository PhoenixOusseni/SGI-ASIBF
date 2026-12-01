<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TAMARCHE.
 */
class Tamarche extends Model
{
    protected $table = 'tamarche';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'code_mou',
        'code_pays',
        'intitule_mar',
        'finance',
        'montantht_mar',
        'montanttt_mar',
        'delaiexe_mar',
        'valdelai',
        'datenotifp_mar',
        'datesign_mar',
        'dateenreg_mar',
        'dateos_mar',
        'datefin_mar',
        'regime_mar',
        'tavance',
        'avdem_mar',
        'dateavdem_mar',
        'tchoix',
        'texe',
        'valbexe_mar',
        'delgar_mar',
        'valdelg',
        'daterecep_mar',
        'datereced_mar',
        'etat_mar',
        'desc_mar',
        'type_mar',
        'abbrev_mar',
        'daterecepprev_mar',
        'bureaucontr_mar',
        'datecbe_mar',
        'numanmar',
        'numtotmar',
        'annee_mar',
        'type1_mar',
        'encours',
        'tauxmaximp_mar',
        'daterecedtheo_mar',
        'montantmaximp_mar',
        'btlm',
        'bmlm',
        'datedemrd',
        'datedemrp',
        'datedemcbe',
        'visible_mar',
        'retgarantie',
        'tauxretgarantie',
        'num_cptemar',
        'cautbonexec',
        'tauxbonexec',
        'cautavandem',
        'tauxavandem',
        'ref_mar_moe',
        'mou_mar',
        'moe_mar',
        'delai_init',
        'valdelai_init',
        'montantht_mar_init',
        'montanttc_mar_init',
        'mou_delegue_mar',
        'banque_retgarantie',
        'ref_cautionretgar',
        'type_renumeration',
        'code_mou_delegue',
        'banque_bonexec',
        'ref_bonexec',
        'banque_avance_dem',
        'ref_avancedem',
        'distance_km',
        'num_cptemargnle',
        'nbrejrspaiefacture',
        'banquelocal_facture',
        'banquedevise_facture',
        'tauxbanquelocal',
        'tauxbanquedevise',
        'num_cptebanquelocal',
        'num_cptebanquedevise',
        'datesuspension_mar',
        'montantpenalite_mar',
        'province_mar',
        'img_rp',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'montantht_mar' => 'decimal:0',
            'montanttt_mar' => 'decimal:0',
            'delaiexe_mar' => 'integer',
            'datenotifp_mar' => 'datetime',
            'datesign_mar' => 'datetime',
            'dateenreg_mar' => 'datetime',
            'dateos_mar' => 'datetime',
            'datefin_mar' => 'datetime',
            'tavance' => 'integer',
            'avdem_mar' => 'decimal:0',
            'dateavdem_mar' => 'datetime',
            'texe' => 'integer',
            'valbexe_mar' => 'decimal:0',
            'delgar_mar' => 'integer',
            'daterecep_mar' => 'datetime',
            'datereced_mar' => 'datetime',
            'daterecepprev_mar' => 'datetime',
            'datecbe_mar' => 'datetime',
            'numanmar' => 'integer',
            'numtotmar' => 'integer',
            'tauxmaximp_mar' => 'integer',
            'daterecedtheo_mar' => 'datetime',
            'montantmaximp_mar' => 'decimal:4',
            'datedemrd' => 'datetime',
            'datedemrp' => 'datetime',
            'datedemcbe' => 'datetime',
            'tauxretgarantie' => 'decimal:3',
            'tauxbonexec' => 'decimal:3',
            'tauxavandem' => 'decimal:3',
            'delai_init' => 'integer',
            'montantht_mar_init' => 'decimal:0',
            'montanttc_mar_init' => 'decimal:0',
            'distance_km' => 'decimal:4',
            'nbrejrspaiefacture' => 'integer',
            'tauxbanquelocal' => 'decimal:3',
            'tauxbanquedevise' => 'decimal:3',
            'datesuspension_mar' => 'datetime',
            'montantpenalite_mar' => 'decimal:3',
        ];
    }
}
