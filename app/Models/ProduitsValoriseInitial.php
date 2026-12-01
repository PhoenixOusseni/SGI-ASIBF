<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PRODUITS_VALORISE_INITIAL.
 */
class ProduitsValoriseInitial extends Model
{
    protected $table = 'produits_valorise_initial';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_xts',
        'qute_xts',
        'fdate',
        'cmup_xts',
        'etat_xts',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qute_xts' => 'decimal:3',
            'fdate' => 'datetime',
            'cmup_xts' => 'decimal:3',
        ];
    }
}
