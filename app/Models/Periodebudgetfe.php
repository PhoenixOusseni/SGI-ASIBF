<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PERIODEBUDGETFE.
 */
class Periodebudgetfe extends Model
{
    protected $table = 'periodebudgetfe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'codeperi_bdg',
        'datedebut_bdg',
        'datefin_bdg',
        'userinsert_bdg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datedebut_bdg' => 'datetime',
            'datefin_bdg' => 'datetime',
        ];
    }
}
