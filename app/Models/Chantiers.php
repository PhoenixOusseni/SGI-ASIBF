<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CHANTIERS.
 */
class Chantiers extends Model
{
    protected $table = 'chantiers';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_chan',
        'ref_mar',
        'code_chan',
        'lib_chan',
        'lieu_chant',
        'num_cptechant',
        'niv_exec_chantier',
        'etat_chantier',
        'distance_km',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_chan' => 'integer',
            'niv_exec_chantier' => 'integer',
            'distance_km' => 'decimal:4',
        ];
    }
}
