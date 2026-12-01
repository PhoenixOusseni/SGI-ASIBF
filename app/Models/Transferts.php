<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TRANSFERTS.
 */
class Transferts extends Model
{
    protected $table = 'transferts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_transf',
        'date_transf',
        'user_transf',
        'observation',
        'etat_transf',
        'code_mag_depart',
        'code_mag_arrive',
        'date_validation',
        'user_valid_transf',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_transf' => 'integer',
            'date_transf' => 'datetime',
            'date_validation' => 'datetime',
        ];
    }
}
