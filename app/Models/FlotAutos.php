<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FLOT_AUTOS.
 */
class FlotAutos extends Model
{
    protected $table = 'flot_autos';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_flot',
        'libelle',
        'statut',
        'debut',
        'fin',
        'num_police_assurance',
        'is_active',
        'date_insert',
        'user_insert',
        'update_user',
        'update_date',
        'user_validate',
        'validate_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_flot' => 'decimal:4',
            'debut' => 'datetime',
            'fin' => 'datetime',
            'date_insert' => 'datetime',
            'update_date' => 'datetime',
            'validate_date' => 'datetime',
        ];
    }
}
