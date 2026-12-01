<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SCOEFFDRS.
 */
class Scoeffdrs extends Model
{
    protected $table = 'scoeffdrs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'an_coeff',
        'conso_coeff',
        'conson_coeff',
        'code_xts',
        'code_drs',
        'val_coeff',
        'magasinier',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'an_coeff' => 'decimal:4',
            'conso_coeff' => 'decimal:4',
            'conson_coeff' => 'decimal:4',
            'val_coeff' => 'decimal:4',
        ];
    }
}
