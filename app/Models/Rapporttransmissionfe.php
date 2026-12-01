<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.RAPPORTTRANSMISSIONFE.
 */
class Rapporttransmissionfe extends Model
{
    protected $table = 'rapporttransmissionfe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_fich',
        'num_rap',
        'date_rap',
        'usertrans_rap',
        'date_fich',
        'montant_fich',
        'datetrans_rap',
        'datercep_rap',
        'userecep_rap',
        'sens_rap',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_rap' => 'decimal:4',
            'date_rap' => 'datetime',
            'date_fich' => 'datetime',
            'montant_fich' => 'decimal:4',
            'datetrans_rap' => 'datetime',
            'datercep_rap' => 'datetime',
        ];
    }
}
