<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.F_COMPTEA.
 */
class FComptea extends Model
{
    protected $table = 'f_comptea';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'n_analytique',
        'ca_num',
        'cbca_num',
        'ca_intitule',
        'ca_type',
        'ca_classement',
        'cbca_classement',
        'ca_raccourci',
        'cbca_raccourci',
        'ca_report',
        'n_analyse',
        'ca_saut',
        'ca_sommeil',
        'ca_datecreate',
        'ca_domaine',
        'ca_achat',
        'ca_vente',
        'co_no',
        'cbco_no',
        'ca_statut',
        'ca_datecreationaffaire',
        'ca_dateacceptaffaire',
        'ca_datedebutaffaire',
        'ca_datefinaffaire',
        'ca_modefacturation',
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
            'n_analytique' => 'decimal:0',
            'ca_type' => 'decimal:0',
            'ca_report' => 'decimal:0',
            'n_analyse' => 'decimal:0',
            'ca_saut' => 'decimal:0',
            'ca_sommeil' => 'decimal:0',
            'ca_datecreate' => 'datetime',
            'ca_domaine' => 'decimal:0',
            'ca_achat' => 'decimal:6',
            'ca_vente' => 'decimal:6',
            'co_no' => 'decimal:0',
            'cbco_no' => 'decimal:0',
            'ca_statut' => 'decimal:0',
            'ca_datecreationaffaire' => 'datetime',
            'ca_dateacceptaffaire' => 'datetime',
            'ca_datedebutaffaire' => 'datetime',
            'ca_datefinaffaire' => 'datetime',
            'ca_modefacturation' => 'decimal:0',
            'cbprot' => 'decimal:0',
            'cbmarq' => 'decimal:0',
            'cbmodification' => 'datetime',
            'cbreplication' => 'decimal:0',
            'cbflag' => 'decimal:0',
        ];
    }
}
