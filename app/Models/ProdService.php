<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PROD_SERVICE.
 */
class ProdService extends Model
{
    protected $table = 'prod_service';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'libelle',
        'unite',
        'type',
        'code_centre_interet',
        'num_mois_odm',
        'etapes_douane',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_mois_odm' => 'decimal:4',
            'etapes_douane' => 'decimal:4',
        ];
    }
}
