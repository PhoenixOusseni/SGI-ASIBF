<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.BUDGETFE_SECTION.
 */
class BudgetfeSection extends Model
{
    protected $table = 'budgetfe_section';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_bdg',
        'ref_sect',
        'montantalloue_bdg',
        'userinsert_bdg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'montantalloue_bdg' => 'decimal:0',
        ];
    }
}
