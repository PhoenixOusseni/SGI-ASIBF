<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TEMP_VEH.
 */
class TempVeh extends Model
{
    protected $table = 'temp_veh';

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
            'prix_loc_jour' => 'decimal:4',
            'prix_loc_mois' => 'decimal:4',
        ];
    }
}
