<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUIT_MAGASIN.
 */
class ProduitMagasin extends Model
{
    protected $table = 'produit_magasin';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'code_mag',
        'quantite',
        'quantite_old',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantite' => 'decimal:3',
            'quantite_old' => 'integer',
        ];
    }
}
