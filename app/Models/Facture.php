<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FACTURE.
 */
class Facture extends Model
{
    protected $table = 'facture';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_ordre',
        'ref_mar',
        'num_facture',
        'date_facture',
        'montantf_htva',
        'montantf_ttc',
        'num_decompte',
        'type_pieces',
        'ref_pieces',
        'observations',
        'type_facture',
        'retenue',
        'mt_tva',
        'date_reglement',
        'datedepot_facture',
        'montantfr_htva',
        'montantf_ht',
        'montantfr_ht',
        'montantfr_ttc',
        'montantfr_payer',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_facture' => 'datetime',
            'montantf_htva' => 'decimal:0',
            'montantf_ttc' => 'decimal:0',
            'retenue' => 'decimal:0',
            'mt_tva' => 'decimal:0',
            'date_reglement' => 'datetime',
            'datedepot_facture' => 'datetime',
            'montantfr_htva' => 'decimal:0',
            'montantf_ht' => 'decimal:0',
            'montantfr_ht' => 'decimal:0',
            'montantfr_ttc' => 'decimal:0',
            'montantfr_payer' => 'decimal:0',
        ];
    }
}
