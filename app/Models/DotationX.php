<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DOTATION_X.
 */
class DotationX extends Model
{
    protected $table = 'dotation_x';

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
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datedotation' => 'datetime',
            'val_dot' => 'decimal:0',
            'index_actuel' => 'decimal:5',
            'index_precedent' => 'decimal:5',
        ];
    }
}
