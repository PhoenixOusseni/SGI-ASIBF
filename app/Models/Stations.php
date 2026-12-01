<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.STATIONS.
 */
class Stations extends Model
{
    protected $table = 'stations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nom_sta',
        'lieu_sta',
        'qte_stock_carb',
        'seuil_appro',
        'type_station',
        'pays',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qte_stock_carb' => 'integer',
            'seuil_appro' => 'integer',
        ];
    }
}
