<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RAPPORT_DAS.
 */
class RapportDas extends Model
{
    protected $table = 'rapport_das';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_rap_das',
        'num_sort',
        'date_sort',
        'user_sort_insert',
        'user_conf_mag',
        'user_conf_dir',
        'date_conf_mag',
        'date_conf_dir',
        'user_sort_valid',
        'date_sort_valid',
        'valeur_totale',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_sort' => 'decimal:4',
            'date_sort' => 'datetime',
            'date_conf_mag' => 'datetime',
            'date_conf_dir' => 'datetime',
            'date_sort_valid' => 'datetime',
            'valeur_totale' => 'decimal:3',
        ];
    }
}
