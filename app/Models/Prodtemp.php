<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODTEMP.
 */
class Prodtemp extends Model
{
    protected $table = 'prodtemp';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'item',
        'numdas',
        'datedas',
        'periodedas',
        'andas',
        'moisdas',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numdas' => 'decimal:4',
            'datedas' => 'datetime',
            'andas' => 'decimal:4',
            'moisdas' => 'decimal:4',
        ];
    }
}
