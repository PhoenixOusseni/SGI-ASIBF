<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMMANDES.
 */
class Commandes extends Model
{
    protected $table = 'commandes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_cmd',
        'conditions_paiement',
        'date_etablissement_bc',
        'incoterms',
        'montant_cmd',
        'delai_paiement',
        'devise',
        'date_debut_projet',
        'date_fin_projet',
        'num_cotation',
        'devise_cmd',
        'type_commande',
        'montant_avance',
        'mode_reglement',
        'date_arc',
        'type_document',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_etablissement_bc' => 'datetime',
            'montant_cmd' => 'decimal:3',
            'delai_paiement' => 'datetime',
            'date_debut_projet' => 'datetime',
            'date_fin_projet' => 'datetime',
            'montant_avance' => 'decimal:3',
            'date_arc' => 'datetime',
        ];
    }
}
