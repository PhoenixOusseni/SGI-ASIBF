<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FICHEPLAFOND.
 */
class Ficheplafond extends Model
{
    protected $table = 'ficheplafond';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'montantplafond',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'montantplafond' => 'decimal:4',
        ];
    }
}
