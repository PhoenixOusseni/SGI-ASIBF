<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DEPENSES.
 */
class Depenses extends Model
{
    protected $table = 'depenses';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_depense',
        'date_depense',
        'date_limite_reglement',
        'montant_depense',
        'num_type',
        'num_expd',
        'intitule_depense',
        'num_facture',
        'nom_percepteur',
        'reference_depense',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_depense' => 'decimal:4',
            'date_depense' => 'datetime',
            'date_limite_reglement' => 'datetime',
            'montant_depense' => 'decimal:3',
            'num_type' => 'integer',
        ];
    }
}
