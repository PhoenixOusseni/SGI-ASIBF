<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ASSURANCE_MARCHE.
 */
class AssuranceMarche extends Model
{
    protected $table = 'assurance_marche';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_police',
        'code_assureur',
        'date_debut_assur',
        'date_fin_assur',
        'ref_mar',
        'montant_assur_mar',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_debut_assur' => 'datetime',
            'date_fin_assur' => 'datetime',
            'montant_assur_mar' => 'decimal:0',
        ];
    }
}
