<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.REPARATIONS.
 */
class Reparations extends Model
{
    protected $table = 'reparations';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_rep',
        'num_vehi',
        'num_type_panne',
        'matri_declarant',
        'date_declaration',
        'date_entree_garage',
        'matri_affect_rep',
        'date_sortie',
        'matri_ctrl_garage',
        'matri_ctrl_utilisateur',
        'usertinsert',
        'dateinsert',
        'etat_reparation',
        'description_panne',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_rep' => 'decimal:4',
            'num_vehi' => 'decimal:4',
            'num_type_panne' => 'decimal:4',
            'date_declaration' => 'datetime',
            'date_entree_garage' => 'datetime',
            'date_sortie' => 'datetime',
        ];
    }
}
