<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CP_MENSUEL_DETAIL.
 */
class CpMensuelDetail extends Model
{
    protected $table = 'cp_mensuel_detail';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'annee',
        'mois',
        'montant',
        'intitule',
        'numerocheque',
        'banque',
        'dateop',
        'numeroecriture',
        'baseappli',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'mois' => 'integer',
            'montant' => 'integer',
            'dateop' => 'datetime',
            'numeroecriture' => 'decimal:4',
        ];
    }
}
