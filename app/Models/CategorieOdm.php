<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CATEGORIE_ODM.
 */
class CategorieOdm extends Model
{
    protected $table = 'categorie_odm';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nom_categorie_odm',
        'tranche',
        'frais_mensuels',
        'frais_vivres',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'frais_mensuels' => 'decimal:4',
            'frais_vivres' => 'decimal:4',
        ];
    }
}
