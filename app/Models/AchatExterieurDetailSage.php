<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ACHAT_EXTERIEUR_DETAIL_SAGE.
 */
class AchatExterieurDetailSage extends Model
{
    protected $table = 'achat_exterieur_detail_sage';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ca_num',
        'montant',
        'fcomptable',
        'anneedep',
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
