<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIES_XTSTEMP.
 */
class SortiesXtstemp extends Model
{
    protected $table = 'sorties_xtstemp';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'num_sort',
        'maj_sort',
        'val_sort',
        'qute_sort',
        'valid_sort',
        'invalid_sort',
        'date_sort_insert',
        'date_sort_update',
        'user_sort_insert',
        'user_sort_update',
        'solkartsort',
        'validpatron',
        'quteprop',
        'observation',
        'pu_sort',
        'numseriepneu',
        'codefamille',
        'codef',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sort' => 'integer',
            'qute_sort' => 'decimal:3',
            'date_sort_insert' => 'datetime',
            'date_sort_update' => 'datetime',
            'solkartsort' => 'integer',
            'quteprop' => 'decimal:3',
            'pu_sort' => 'decimal:4',
            'codefamille' => 'decimal:4',
        ];
    }
}
