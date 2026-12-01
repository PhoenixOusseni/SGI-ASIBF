<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.VEHICULESTEST.
 */
class Vehiculestest extends Model
{
    protected $table = 'vehiculestest';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'imma_vehi',
        'prix_loc_jour',
        'prix_loc_mois',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prix_loc_jour' => 'decimal:5',
            'prix_loc_mois' => 'decimal:5',
        ];
    }
}
