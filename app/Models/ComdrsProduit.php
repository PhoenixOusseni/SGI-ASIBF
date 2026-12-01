<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMDRS_PRODUIT.
 */
class ComdrsProduit extends Model
{
    protected $table = 'comdrs_produit';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numcom_drs',
        'code_xts',
        'stockphy_drs',
        'qutederappro_drs',
        'qutestock_drs',
        'prix',
        'quteappro_drs',
        'datederappro_drs',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'stockphy_drs' => 'decimal:4',
            'qutederappro_drs' => 'decimal:3',
            'qutestock_drs' => 'decimal:3',
            'prix' => 'decimal:3',
            'quteappro_drs' => 'decimal:3',
            'datederappro_drs' => 'datetime',
        ];
    }
}
