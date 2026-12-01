<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ENTREEPIECE.
 */
class EntreePieceEntete extends Model
{
    protected $table = 'entreepiece';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numentree',
        'dateentree',
        'matri_emp',
        'numfournisseur',
        'facture',
        'val_ent',
        'user_ent',
        'date_enreg_ent',
        'user_valid_ent',
        'date_valid_ent',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dateentree' => 'datetime',
            'date_enreg_ent' => 'datetime',
            'date_valid_ent' => 'datetime',
        ];
    }
}
