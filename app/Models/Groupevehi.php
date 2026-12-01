<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GROUPEVEHI.
 */
class Groupevehi extends Model
{
    protected $table = 'groupevehi';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_grp',
        'interva1',
        'interva2',
        'intervb1',
        'intervb2',
        'tauxtol',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'interva1' => 'decimal:2',
            'interva2' => 'decimal:2',
            'intervb1' => 'decimal:2',
            'intervb2' => 'decimal:2',
            'tauxtol' => 'integer',
        ];
    }
}
