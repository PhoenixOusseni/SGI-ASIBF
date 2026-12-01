<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CENTRE_INTERET_REGROUP.
 */
class CentreInteretRegroup extends Model
{
    protected $table = 'centre_interet_regroup';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_centre_regroup',
        'libelle_centre_regroup',
        'observation',
        'type_centre_int',
        'code_centre_regroupii',
        'compte_cpt',
        'num_item',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_item' => 'decimal:4',
        ];
    }
}
