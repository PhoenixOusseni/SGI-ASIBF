<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.OUVRAGE.
 */
class Ouvrage extends Model
{
    protected $table = 'ouvrage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_ouvrage',
        'code_type',
        'numsite',
        'nom_ouvrage',
        'delais_ouvrage',
        'date_debtrx',
        'date_finprev',
        'date_finefect',
        'valdelai_ouvrage',
        'etat_ouvrage',
        'niv_exec_ouvrage',
        'obs_ouvrage',
        'type_ouvrage',
        'num_cpteouv',
        'code_centre_interet',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'delais_ouvrage' => 'integer',
            'date_debtrx' => 'datetime',
            'date_finprev' => 'datetime',
            'date_finefect' => 'datetime',
            'niv_exec_ouvrage' => 'integer',
        ];
    }
}
