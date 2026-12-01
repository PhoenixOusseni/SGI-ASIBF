<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DETAIL_FICHE_DRS.
 */
class DetailFicheDrs extends Model
{
    protected $table = 'detail_fiche_drs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'stockphy_drs',
        'qutederappro_drs',
        'qutestock_drs',
        'prix',
        'quteappro_drs',
        'datederappro_drs',
        'code_drs',
        'design_art',
        'unit_art',
        'montant_ligne',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stockphy_drs' => 'decimal:4',
            'qutederappro_drs' => 'decimal:3',
            'qutestock_drs' => 'decimal:3',
            'prix' => 'decimal:3',
            'quteappro_drs' => 'decimal:3',
            'datederappro_drs' => 'datetime',
            'montant_ligne' => 'decimal:3',
        ];
    }
}
