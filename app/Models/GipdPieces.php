<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_PIECES.
 */
class GipdPieces extends Model
{
    protected $table = 'gipd_pieces';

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
        'serialnum',
        'refpiece',
        'marquepiece',
        'active',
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
            'active' => 'integer',
        ];
    }
}
