<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ACHAT_EXTERIEUR_SAGE_FSSEUR.
 */
class AchatExterieurSageFsseur extends Model
{
    protected $table = 'achat_exterieur_sage_fsseur';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ca_num',
        'montant',
        'fcomptable',
        'ct_num',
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
