<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AUTRES_DESTINATION.
 */
class AutresDestination extends Model
{
    protected $table = 'autres_destination';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_dest',
        'libelle_dest',
        'observation',
        'ref_soussect',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code_dest' => 'integer',
        ];
    }
}
