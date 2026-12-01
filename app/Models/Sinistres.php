<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SINISTRES.
 */
class Sinistres extends Model
{
    protected $table = 'sinistres';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_sinistre',
        'lieu',
        'date_sinistre',
        'etat',
        'montant',
        'observation',
        'etat_conf',
        'num_police_assurance',
        'date_insert',
        'user_insert',
        'is_active',
        'update_user',
        'update_date',
        'is_declare',
        'user_validate',
        'validate_date',
        'num_payement',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sinistre' => 'decimal:4',
            'date_sinistre' => 'datetime',
            'montant' => 'decimal:4',
            'date_insert' => 'datetime',
            'update_date' => 'datetime',
            'validate_date' => 'datetime',
        ];
    }
}
