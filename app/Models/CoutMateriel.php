<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COUT_MATERIEL.
 */
class CoutMateriel extends Model
{
    protected $table = 'cout_materiel';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'annee',
        'ec_sens',
        'montant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'ec_sens' => 'integer',
            'montant' => 'decimal:0',
        ];
    }
}
