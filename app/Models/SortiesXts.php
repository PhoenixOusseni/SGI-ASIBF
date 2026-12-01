<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIES_XTS.
 */
class SortiesXts extends Model
{
    protected $table = 'sorties_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_sort',
        'code_xts',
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
        'observation',
        'pu_sort',
        'codefamille',
        'numseriepneu',
        'codef',
        'designation_xts',
        'situainv_ag',
        'datesituainv_ag',
        'qutesuppr_majstock',
        'comptabilise',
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
            'pu_sort' => 'decimal:4',
            'codefamille' => 'decimal:4',
            'datesituainv_ag' => 'datetime',
            'qutesuppr_majstock' => 'decimal:4',
        ];
    }
}
