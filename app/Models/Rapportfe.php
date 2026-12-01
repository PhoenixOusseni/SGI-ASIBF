<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RAPPORTFE.
 */
class Rapportfe extends Model
{
    protected $table = 'rapportfe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_rap',
        'date_rap',
        'num_fiche',
        'initiateur_rap',
        'datedep_rap',
        'datefin_rap',
        'heuredep_rap',
        'heurefin_rap',
        'user_rap',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_rap' => 'datetime',
            'datedep_rap' => 'datetime',
            'datefin_rap' => 'datetime',
            'heuredep_rap' => 'decimal:4',
            'heurefin_rap' => 'decimal:4',
        ];
    }
}
