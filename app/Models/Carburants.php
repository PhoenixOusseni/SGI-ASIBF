<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CARBURANTS.
 */
class Carburants extends Model
{
    protected $table = 'carburants';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lib_car',
        'prix_litre',
        'qute_stock',
        'codep',
        'code_pays',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prix_litre' => 'integer',
            'qute_stock' => 'decimal:3',
        ];
    }
}
