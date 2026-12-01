<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CREDOCS.
 */
class Credocs extends Model
{
    protected $table = 'credocs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_credoc',
        'montant_credoc',
        'date_draft_lc',
        'date_transmission_draft',
        'date_remise_documentaire',
        'date_paiement_facture',
        'date_limite_expedition',
        'date_limite_paiement_lc',
        'date_validite_lc',
        'montant_credit_relais',
        'date_lc',
        'num_lc',
        'banque_emettrice',
        'amendements_lc',
        'montant_paye',
        'num_cmd',
        'solde_progressif',
        'devise_credocs',
        'intitule_credoc',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_credoc' => 'decimal:4',
            'montant_credoc' => 'decimal:3',
            'date_draft_lc' => 'datetime',
            'date_transmission_draft' => 'datetime',
            'date_remise_documentaire' => 'datetime',
            'date_paiement_facture' => 'datetime',
            'date_limite_expedition' => 'datetime',
            'date_limite_paiement_lc' => 'datetime',
            'date_validite_lc' => 'datetime',
            'montant_credit_relais' => 'decimal:3',
            'date_lc' => 'datetime',
            'montant_paye' => 'decimal:3',
            'solde_progressif' => 'decimal:3',
        ];
    }
}
