<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SUSPENTIONS.
 */
class Suspentions extends Model
{
    protected $table = 'suspentions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_suspention',
        'date_suspension',
        'date_reprise_previsionnelle',
        'date_reprise_effective',
        'observation',
        'etat_conf',
        'num_police_assurance',
        'is_active',
        'date_insert',
        'user_insert',
        'update_user',
        'update_date',
        'user_validate',
        'validate_date',
        'suspention_etat',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id_suspention' => 'decimal:4',
            'date_suspension' => 'datetime',
            'date_reprise_previsionnelle' => 'datetime',
            'date_reprise_effective' => 'datetime',
            'date_insert' => 'datetime',
            'update_date' => 'datetime',
            'validate_date' => 'datetime',
        ];
    }
}
