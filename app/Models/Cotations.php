<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COTATIONS.
 */
class Cotations extends Model
{
    protected $table = 'cotations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_cotation',
        'date_demande_cotation',
        'date_valid_cotation',
        'montant_global',
        'matri_fsseur',
        'ref_mar',
        'etat_cotation',
        'devise_cotation',
        'date_cotation',
        'ref_cotation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_demande_cotation' => 'datetime',
            'date_valid_cotation' => 'datetime',
            'montant_global' => 'decimal:3',
            'date_cotation' => 'datetime',
        ];
    }
}
