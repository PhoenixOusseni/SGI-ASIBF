<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DETAIL_FICHE_ENG.
 */
class DetailFicheEng extends Model
{
    protected $table = 'detail_fiche_eng';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_fich',
        'designdet_fich',
        'autreunitdet_fich',
        'unitdet_fich',
        'numdet_fich',
        'pudet_fich',
        'qutedet_fich',
        'qutedetcumul_fich',
        'montantcumul_fich',
        'montantcumultemp',
        'pu',
        'code_art',
        'indexactuel_fich',
        'indexprecedent_fich',
        'design_comp',
        'num_reg_odm',
        'statut',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numdet_fich' => 'decimal:4',
            'pudet_fich' => 'decimal:4',
            'qutedet_fich' => 'decimal:4',
            'qutedetcumul_fich' => 'decimal:4',
            'montantcumul_fich' => 'decimal:3',
            'montantcumultemp' => 'decimal:3',
            'pu' => 'decimal:3',
            'indexactuel_fich' => 'integer',
            'indexprecedent_fich' => 'integer',
            'num_reg_odm' => 'decimal:4',
        ];
    }
}
