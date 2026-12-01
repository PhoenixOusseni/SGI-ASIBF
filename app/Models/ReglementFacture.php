<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.REGLEMENT_FACTURE.
 */
class ReglementFacture extends Model
{
    protected $table = 'reglement_facture';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_reglement',
        'num_ordre',
        'num_facture',
        'date_facture',
        'date_reglement',
        'mode_reglement',
        'ref_reglement',
        'montantreg_ht',
        'montantreg_ttc',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_facture' => 'datetime',
            'date_reglement' => 'datetime',
            'montantreg_ht' => 'decimal:0',
            'montantreg_ttc' => 'decimal:0',
        ];
    }
}
