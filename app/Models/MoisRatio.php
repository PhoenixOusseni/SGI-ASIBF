<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOIS_RATIO.
 */
class MoisRatio extends Model
{
    protected $table = 'mois_ratio';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numero',
        'annee',
        'mois',
        'date_ratio',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numero' => 'integer',
            'annee' => 'integer',
            'date_ratio' => 'datetime',
        ];
    }
}
