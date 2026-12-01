<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_DOTATIONS.
 */
class GipdDotations extends Model
{
    protected $table = 'gipd_dotations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdotation',
        'datedotation',
        'num_vehi',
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
        'code_centre_regroup',
        'observ_dot',
        'confirm_dot',
        'userconfirm_dot',
        'dateconfirm_dot',
        'num_inter',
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
            'conso_cent' => 'decimal:5',
            'conso100' => 'decimal:4',
            'dateconfirm_dot' => 'datetime',
        ];
    }
}
