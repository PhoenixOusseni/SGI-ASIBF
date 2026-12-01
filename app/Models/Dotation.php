<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DOTATION.
 */
class Dotation extends Model
{
    protected $table = 'dotation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdotation',
        'datedotation',
        'imma_vehi',
        'matri_emp',
        'val_dot',
        'user_dot',
        'regularisation',
        'index_actuel',
        'index_precedent',
        'conso_cent',
        'groupe_vehi',
        'destination_vehi',
        'type_dot',
        'conso100',
        'affect_vehi',
        'num_vehi',
        'date_enreg_dot',
        'user_valid_dot',
        'date_valid_dot',
        'code_nat',
        'code_centre_regroup',
        'observ_dot',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datedotation' => 'datetime',
            'index_actuel' => 'decimal:5',
            'index_precedent' => 'decimal:5',
            'conso_cent' => 'decimal:5',
            'conso100' => 'decimal:4',
            'date_enreg_dot' => 'datetime',
            'date_valid_dot' => 'datetime',
            'code_centre_regroup' => 'decimal:4',
        ];
    }
}
