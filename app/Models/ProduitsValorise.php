<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITS_VALORISE.
 */
class ProduitsValorise extends Model
{
    protected $table = 'produits_valorise';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'code_sfam',
        'design_xts',
        'unit_xts',
        'qute_xts',
        'pu_xts',
        'f_famille',
        'cmup_xts',
        'date_enreg',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_xts' => 'decimal:3',
            'pu_xts' => 'decimal:4',
            'cmup_xts' => 'decimal:4',
            'date_enreg' => 'datetime',
        ];
    }
}
