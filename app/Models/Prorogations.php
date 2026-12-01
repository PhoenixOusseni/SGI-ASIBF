<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PROROGATIONS.
 */
class Prorogations extends Model
{
    protected $table = 'prorogations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_prorogation',
        'date_prorogation',
        'date_effet',
        'date_echeance',
        'etat_conf',
        'num_police_assurance',
        'date_insert',
        'is_active',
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
            'id_prorogation' => 'decimal:4',
            'date_prorogation' => 'datetime',
            'date_effet' => 'datetime',
            'date_echeance' => 'datetime',
            'date_insert' => 'datetime',
            'update_date' => 'datetime',
            'validate_date' => 'datetime',
        ];
    }
}
