<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PERIODE.
 */
class Periode extends Model
{
    protected $table = 'periode';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_per',
        'date_dper',
        'date_fper',
        'duree_per',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_dper' => 'datetime',
            'date_fper' => 'datetime',
            'duree_per' => 'decimal:0',
        ];
    }
}
