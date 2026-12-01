<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITS_COMMANDES.
 */
class ProduitsCommandes extends Model
{
    protected $table = 'produits_commandes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'num_cmd',
        'quantite_cmd',
        'prix_unit',
        'montant_prod_cmd',
        'num_prod_cmd',
        'designation',
        'unite',
        'qte_total',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantite_cmd' => 'decimal:3',
            'prix_unit' => 'decimal:3',
            'montant_prod_cmd' => 'decimal:3',
            'num_prod_cmd' => 'integer',
            'qte_total' => 'decimal:2',
        ];
    }
}
