<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.P_AFFECTFLOTTESUPPR.
 */
class PAffectflottesuppr extends Model
{
    protected $table = 'p_affectflottesuppr';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ref_utilflotte',
        'num_flotte',
        'moisaffect',
        'observ',
        'majutil',
        'supprdot',
        'datesuppr',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datesuppr' => 'datetime',
        ];
    }
}
