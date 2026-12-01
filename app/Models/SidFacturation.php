<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SID_FACTURATION.
 */
class SidFacturation extends Model
{
    protected $table = 'sid_facturation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'abbrev_mar',
        'intitule_mar',
        'lib_chant',
        'annee_mar',
        'code_pays',
        'montantht_mar',
        'montantht_facture',
        'montantht_encaisse',
        'taux_execute',
        'retenu_garantie',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'montantht_mar' => 'decimal:0',
            'montantht_facture' => 'decimal:0',
            'montantht_encaisse' => 'decimal:0',
            'taux_execute' => 'decimal:4',
            'retenu_garantie' => 'decimal:0',
        ];
    }
}
