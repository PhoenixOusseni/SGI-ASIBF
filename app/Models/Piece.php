<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PIECE.
 */
class Piece extends Model
{
    protected $table = 'piece';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'referencepiece',
        'descriptionpiece',
        'qttepiece',
        'stockalerte',
        'prixpiece',
        'num_cat',
        'unite',
        'imgpiece',
        'code_gis',
        'regularite',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qttepiece' => 'decimal:2',
            'stockalerte' => 'decimal:2',
            'prixpiece' => 'decimal:5',
        ];
    }
}
