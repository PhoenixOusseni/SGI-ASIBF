<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.POINTAGES.
 */
class Pointages extends Model
{
    protected $table = 'pointages';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_pointage',
        'num_jour',
        'salaire',
        'periode1',
        'periode2',
        'periode3',
        'periode4',
        'periode5',
        'periode6',
        'periode7',
        'periode8',
        'periode9',
        'periode10',
        'periode11',
        'periode12',
        'periode13',
        'periode14',
        'periode15',
        'periode16',
        'concat',
        'retenu',
        'netapayer',
        'mois',
        'an',
        'pericompt',
        'nb_jour',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'salaire' => 'integer',
            'retenu' => 'integer',
            'netapayer' => 'integer',
            'nb_jour' => 'integer',
        ];
    }
}
