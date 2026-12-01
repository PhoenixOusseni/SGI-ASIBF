<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIESXTSDEVIS.
 */
class Sortiesxtsdevis extends Model
{
    protected $table = 'sortiesxtsdevis';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'num_sort',
        'pu_sort',
        'qute_sort',
        'date_sort_insert',
        'date_sort_update',
        'user_sort_insert',
        'user_sort_update',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sort' => 'integer',
            'pu_sort' => 'integer',
            'qute_sort' => 'decimal:3',
            'date_sort_insert' => 'datetime',
            'date_sort_update' => 'datetime',
        ];
    }
}
