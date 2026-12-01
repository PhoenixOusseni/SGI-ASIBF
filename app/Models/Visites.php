<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.VISITES.
 */
class Visites extends Model
{
    protected $table = 'visites';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_vis',
        'num_vehi',
        'date_vis',
        'frais_vis',
        'anomalie',
        'kilomdeb',
        'kilomfin',
        'datep_vis',
        'situa_vis',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_vis' => 'decimal:0',
            'date_vis' => 'datetime',
            'frais_vis' => 'integer',
            'kilomdeb' => 'integer',
            'kilomfin' => 'integer',
            'datep_vis' => 'datetime',
        ];
    }
}
