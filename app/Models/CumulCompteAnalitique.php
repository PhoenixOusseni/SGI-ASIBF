<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CUMUL_COMPTE_ANALITIQUE.
 */
class CumulCompteAnalitique extends Model
{
    protected $table = 'cumul_compte_analitique';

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
            'montant' => 'decimal:4',
        ];
    }
}
