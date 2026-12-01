<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DECLARATIONDOUANE.
 */
class Declarationdouane extends Model
{
    protected $table = 'declarationdouane';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_decl',
        'num_dpi',
        'date_decl',
        'montant_decl',
        'numfacttrc_decl',
        'bateautrc_decl',
        'contenairtrc_decl',
        'poidstrc_decl',
        'volumetrc_decl',
        'datetrc_decl',
        'colisagetrc_decl',
        'infocotec_decl',
        'numblremdoc_decl',
        'montantremdoc_decl',
        'numfactsect_decl',
        'datefactsect_decl',
        'numtireexo_decl',
        'datetitreexo_decl',
        'dateattfisc_decl',
        'numquittdef_decl',
        'datequittdef_decl',
        'montantquittdef_decl',
        'type_decl',
        'montantfacttrc_decl',
        'refattfisc_decl',
        'beneattfisc_decl',
        'transitairetrc_decl',
        'datecotec_decl',
        'fsseurcotec_decl',
        'montantcotec_decl',
        'poidscotec_decl',
        'volumecotec_decl',
        'numfacttrc_decl1',
        'datetrc_decl1',
        'montantfacttrc_decl1',
        'transitairetrc_decl1',
        'numifu_decl',
        'montantcaf_decl',
        'droitdouane_decl',
        'numdempaie_decl',
        'numbulliquid_decl',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_decl' => 'datetime',
            'montant_decl' => 'decimal:3',
            'datetrc_decl' => 'datetime',
            'montantremdoc_decl' => 'decimal:3',
            'datefactsect_decl' => 'datetime',
            'datetitreexo_decl' => 'datetime',
            'dateattfisc_decl' => 'datetime',
            'datequittdef_decl' => 'datetime',
            'montantquittdef_decl' => 'decimal:3',
            'montantfacttrc_decl' => 'decimal:3',
            'datecotec_decl' => 'datetime',
            'montantcotec_decl' => 'decimal:3',
            'datetrc_decl1' => 'datetime',
            'montantfacttrc_decl1' => 'decimal:3',
            'montantcaf_decl' => 'decimal:4',
            'droitdouane_decl' => 'decimal:4',
        ];
    }
}
