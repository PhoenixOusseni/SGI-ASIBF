<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.COMPTEANALYTIQUEGLOBAL_SAGE.
 */
class CompteanalytiqueglobalSage extends Model
{
    protected $table = 'compteanalytiqueglobal_sage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ca_num',
        'montant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'montant' => 'decimal:3',
        ];
    }
}
