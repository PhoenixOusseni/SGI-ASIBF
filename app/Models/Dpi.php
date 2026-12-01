<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DPI.
 */
class Dpi extends Model
{
    protected $table = 'dpi';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_dpi',
        'date_dpi',
        'montant_dpi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_dpi' => 'datetime',
            'montant_dpi' => 'decimal:3',
        ];
    }
}
