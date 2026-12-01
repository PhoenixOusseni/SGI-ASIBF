<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FINANCEMENT.
 */
class Financement extends Model
{
    protected $table = 'financement';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'code',
        'montant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code' => 'integer',
            'montant' => 'decimal:0',
        ];
    }
}
