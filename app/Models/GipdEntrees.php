<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_ENTREES.
 */
class GipdEntrees extends Model
{
    protected $table = 'gipd_entrees';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numentree',
        'dateentree',
        'matri_emp',
        'numfournisseur',
        'facture',
        'val_ent',
        'user_ent',
        'confirmbecpt',
        'confirmbemag',
        'userconfirbemag',
        'userconfirmbecpt',
        'dateconfirmbemag',
        'dateconfirmbecpt',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dateentree' => 'datetime',
            'val_ent' => 'decimal:0',
            'dateconfirmbemag' => 'datetime',
            'dateconfirmbecpt' => 'datetime',
        ];
    }
}
