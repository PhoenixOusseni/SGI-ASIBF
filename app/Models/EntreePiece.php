<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ENTREE_PIECE.
 */
class EntreePiece extends Model
{
    protected $table = 'entree_piece';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'referencepiece',
        'numentree',
        'pu_ent',
        'qute_ent',
        'observ_ent',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pu_ent' => 'decimal:5',
            'qute_ent' => 'decimal:5',
        ];
    }
}
