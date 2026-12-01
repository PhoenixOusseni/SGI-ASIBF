<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMMANDS.
 */
class Commands extends Model
{
    protected $table = 'commands';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_cmd',
        'nb_colis',
        'montant_cmd',
        'ref_mar',
        'num_chan',
        'statut',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_cmd' => 'decimal:4',
            'nb_colis' => 'decimal:4',
            'montant_cmd' => 'decimal:4',
        ];
    }
}
