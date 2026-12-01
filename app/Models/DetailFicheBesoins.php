<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DETAIL_FICHE_BESOINS.
 */
class DetailFicheBesoins extends Model
{
    protected $table = 'detail_fiche_besoins';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_fiche',
        'code_art',
        'design_art',
        'unit_art',
        'qute_demande',
        'qute_stock',
        'total_ligne',
        'mt_consomme',
        'pu_art',
        'nouv_prod',
        'transformer',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_demande' => 'decimal:3',
            'qute_stock' => 'decimal:3',
            'total_ligne' => 'decimal:3',
            'mt_consomme' => 'decimal:3',
            'pu_art' => 'decimal:3',
        ];
    }
}
