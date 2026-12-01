<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DOTATION_PIECE.
 */
class DotationPiece extends Model
{
    protected $table = 'dotation_piece';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdotation',
        'referencepiece',
        'nbrepiece',
        'pu_dot',
        'observation',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nbrepiece' => 'decimal:2',
            'pu_dot' => 'decimal:5',
        ];
    }
}
