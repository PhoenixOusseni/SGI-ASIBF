<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SORTIE.
 */
class Sortie extends Model
{
    protected $table = 'sortie';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_sortie',
        'numsite',
        'num_vehi',
        'dated_sortie',
        'dater_proba',
        'dater_effect',
        'point_depart',
        'point_arrive',
        'motif_sortie',
        'code_garage',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dated_sortie' => 'datetime',
            'dater_proba' => 'datetime',
            'dater_effect' => 'datetime',
        ];
    }
}
