<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AVENANT.
 */
class Avenant extends Model
{
    protected $table = 'avenant';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_avena',
        'ref_mar',
        'objet_avena',
        'mont_av_ht',
        'delaiexe_avena',
        'datefin_avena',
        'montant_av_ttc',
        'cautbonexec',
        'tauxbonexec',
        'cautavandem',
        'tauxavandem',
        'datedeb_avena',
        'valdelai',
        'montantbase_ht',
        'montantbase_ttc',
        'delaibase',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mont_av_ht' => 'decimal:0',
            'delaiexe_avena' => 'integer',
            'datefin_avena' => 'datetime',
            'montant_av_ttc' => 'decimal:0',
            'tauxbonexec' => 'decimal:3',
            'tauxavandem' => 'decimal:3',
            'datedeb_avena' => 'datetime',
            'montantbase_ht' => 'decimal:0',
            'montantbase_ttc' => 'decimal:0',
            'delaibase' => 'integer',
        ];
    }
}
