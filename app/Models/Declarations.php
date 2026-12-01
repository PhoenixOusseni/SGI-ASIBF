<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DECLARATIONS.
 */
class Declarations extends Model
{
    protected $table = 'declarations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_decl',
        'num_decl',
        'ref_mar',
        'regime_decl',
        'colisage_decl',
        'nomfsseur_decl',
        'valfob_decl',
        'nbrecolis_decl',
        'poids_decl',
        'volume_decl',
        'date_decl',
        'numdpi_decl',
        'numfact_decl',
        'numref_decl',
        'numimma_decl',
        'naturemse_decl',
        'numimma2_decl',
        'numimma3_decl',
        'nbretc40',
        'nbretc20',
        'nomnavire',
        'datearrivnavire',
        'datearrivcamion',
        'chauffeurcamion',
        'numimma22_decl',
        'numimma33_decl',
        'num_sommier',
        'dateinsert',
        'userinsert',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valfob_decl' => 'decimal:3',
            'nbrecolis_decl' => 'integer',
            'poids_decl' => 'integer',
            'volume_decl' => 'integer',
            'date_decl' => 'datetime',
            'numimma2_decl' => 'decimal:4',
            'numimma3_decl' => 'decimal:4',
            'nbretc40' => 'decimal:4',
            'nbretc20' => 'decimal:4',
            'datearrivnavire' => 'datetime',
            'datearrivcamion' => 'datetime',
            'dateinsert' => 'datetime',
        ];
    }
}
