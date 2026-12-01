<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.VEHICULE_FLOTS.
 */
class VehiculeFlots extends Model
{
    protected $table = 'vehicule_flots';

    public $timestamps = false;

    public $incrementing = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_vehi',
        'id_flot',
        'prime_ttc',
        'prime_ht',
        'date_insert',
        'user_insert',
        'exclude_user',
        'exclude_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_flot' => 'decimal:4',
            'prime_ttc' => 'decimal:3',
            'prime_ht' => 'decimal:3',
            'date_insert' => 'datetime',
            'exclude_date' => 'datetime',
        ];
    }
}
