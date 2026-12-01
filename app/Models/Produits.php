<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITS.
 */
class Produits extends Model
{
    protected $table = 'produits';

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
        'com_etat',
        'solkar',
        'majkar',
        'majreg',
        'datereg',
        'min_xts',
        'seuilrev',
        'valconvert',
        'unitconvert',
        'pu_xts',
        'numseriepneu',
        'desact',
        'f_famille',
        'valcond',
        'min_xtsanc',
        'dellivr_xts',
        'cmup_xts',
        'user_prod_insert',
        'date_prod_insert',
        'stockavmaj',
        'ajoutetatseuil',
        'valetatseuil',
        'lieucommande',
        'max_xts',
        'refpiece',
        'marquepiece',
        'etatinv_ag',
        'qute_xts_old',
        'date_inventaire',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_xts' => 'decimal:3',
            'solkar' => 'decimal:0',
            'datereg' => 'datetime',
            'min_xts' => 'decimal:3',
            'seuilrev' => 'integer',
            'valconvert' => 'integer',
            'pu_xts' => 'decimal:4',
            'min_xtsanc' => 'decimal:3',
            'dellivr_xts' => 'integer',
            'cmup_xts' => 'decimal:4',
            'date_prod_insert' => 'datetime',
            'stockavmaj' => 'decimal:3',
            'max_xts' => 'decimal:3',
            'qute_xts_old' => 'decimal:0',
            'date_inventaire' => 'datetime',
        ];
    }
}
