<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TEMP_PRODUITS.
 */
class TempProduits extends Model
{
    protected $table = 'temp_produits';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'code_sfam',
        'design_xts',
        'unit_xts',
        'qute_xts',
        'datereg',
        'pu_xts',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_xts' => 'decimal:3',
            'datereg' => 'datetime',
            'pu_xts' => 'decimal:4',
        ];
    }
}
