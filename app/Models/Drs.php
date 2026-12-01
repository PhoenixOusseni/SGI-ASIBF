<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DRS.
 */
class Drs extends Model
{
    protected $table = 'drs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdrs',
        'date_drs',
        'magasinier',
        'matri_emp',
        'situation',
        'etat',
        'destination',
        'andebut_drs',
        'anfin_drs',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_drs' => 'datetime',
            'andebut_drs' => 'decimal:4',
            'anfin_drs' => 'decimal:4',
        ];
    }
}
