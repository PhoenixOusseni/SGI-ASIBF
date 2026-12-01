<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CONTRATPRTS.
 */
class Contratprts extends Model
{
    protected $table = 'contratprts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numcrtprt',
        'ref_mar',
        'datedebcrtprt',
        'dureecrtprt',
        'datefincrtprt',
        'natprescrtprt',
        'dateruptcrtprt',
        'montatcrtprt',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datedebcrtprt' => 'datetime',
            'dureecrtprt' => 'integer',
            'datefincrtprt' => 'datetime',
            'dateruptcrtprt' => 'datetime',
            'montatcrtprt' => 'integer',
        ];
    }
}
