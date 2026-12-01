<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.BUDGETFE.
 */
class Budgetfe extends Model
{
    protected $table = 'budgetfe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_bdg',
        'codeperi_bdg',
        'date_bdg',
        'montant_bdg',
        'numod_bdg',
        'userinsert_bdg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_bdg' => 'datetime',
            'montant_bdg' => 'decimal:0',
        ];
    }
}
