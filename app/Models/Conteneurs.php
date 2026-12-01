<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CONTENEURS.
 */
class Conteneurs extends Model
{
    protected $table = 'conteneurs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_conteneur',
        'ref_conteneur',
        'immat_conteneur',
        'immat_camion',
        'immat_porte_char',
        'nom_chauffeur',
        'num_expd',
        'type_tc',
        'date_depart_ctn_charge_port',
        'date_arrivee_ctn_vide_port',
        'poids',
        'montant_surestari',
        'num_declaration_douane',
        'date_obtention_exo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_conteneur' => 'decimal:4',
            'date_depart_ctn_charge_port' => 'datetime',
            'date_arrivee_ctn_vide_port' => 'datetime',
            'poids' => 'decimal:3',
            'montant_surestari' => 'decimal:3',
            'date_obtention_exo' => 'datetime',
        ];
    }
}
