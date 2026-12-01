<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.F_ECRITUREA.
 */
class FEcriturea extends Model
{
    protected $table = 'f_ecriturea';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ec_no',
        'n_analytique',
        'ea_ligne',
        'ca_num',
        'cbca_num',
        'ea_montant',
        'ea_quantite',
        'cbprot',
        'cbmarq',
        'cbcreateur',
        'cbmodification',
        'cbreplication',
        'cbflag',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ec_no' => 'decimal:0',
            'n_analytique' => 'decimal:0',
            'ea_ligne' => 'decimal:0',
            'ea_montant' => 'decimal:6',
            'ea_quantite' => 'decimal:6',
            'cbprot' => 'decimal:0',
            'cbmarq' => 'decimal:0',
            'cbmodification' => 'datetime',
            'cbreplication' => 'decimal:0',
            'cbflag' => 'decimal:0',
        ];
    }
}
