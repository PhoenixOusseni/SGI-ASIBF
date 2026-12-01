<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DRS_PIECE.
 */
class DrsPiece extends Model
{
    protected $table = 'drs_piece';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdrs',
        'referencepiece',
        'qute_derappro',
        'date_derappro',
        'qute_appro',
        'vsorttotal',
        'diff',
        'temps',
        'quantitestock',
        'prix',
        'stockphys',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_derappro' => 'decimal:5',
            'date_derappro' => 'datetime',
            'qute_appro' => 'decimal:5',
            'vsorttotal' => 'decimal:5',
            'diff' => 'decimal:5',
            'temps' => 'decimal:5',
            'quantitestock' => 'decimal:3',
            'prix' => 'decimal:3',
            'stockphys' => 'decimal:3',
        ];
    }
}
