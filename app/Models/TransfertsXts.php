<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.TRANSFERTS_XTS.
 */
class TransfertsXts extends Model
{
    protected $table = 'transferts_xts';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_transf',
        'code_xts',
        'design_xts',
        'observation',
        'qte_transf',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_transf' => 'integer',
            'qte_transf' => 'decimal:3',
        ];
    }
}
