<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_DOTATION_XTS.
 */
class GipdDotationXts extends Model
{
    protected $table = 'gipd_dotation_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numdotation',
        'referencepiece',
        'nbrepiece',
        'pu_dot',
        'observation',
        'nbpiece_repport',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nbrepiece' => 'decimal:2',
            'pu_dot' => 'decimal:5',
            'nbpiece_repport' => 'decimal:0',
        ];
    }
}
