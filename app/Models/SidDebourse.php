<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SID_DEBOURSE.
 */
class SidDebourse extends Model
{
    protected $table = 'sid_debourse';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_mar',
        'abbrev_mar',
        'intitule_mar',
        'lib_chan',
        'centre_interet',
        'centre_regroup',
        'typecentre',
        'somme',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'somme' => 'decimal:4',
        ];
    }
}
