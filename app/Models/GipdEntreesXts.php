<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_ENTREES_XTS.
 */
class GipdEntreesXts extends Model
{
    protected $table = 'gipd_entrees_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'referencepiece',
        'numentree',
        'pu_ent',
        'qute_ent',
        'observ_ent',
        'qute_repport',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pu_ent' => 'decimal:5',
            'qute_ent' => 'decimal:5',
            'qute_repport' => 'decimal:0',
        ];
    }
}
