<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.DISPOSITIONS.
 */
class Dispositions extends Model
{
    protected $table = 'dispositions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_dispo',
        'num_vehi',
        'numero_od',
        'num_chan',
        'date_depart_siege',
        'date_arrivee_site',
        'date_depart_site',
        'date_retour_siege',
        'matri_emp',
        'temps_mis',
        'montant_total',
        'etat_omd',
        'ref_mar',
        'dateinsert',
        'userinsert',
        'code_pays',
        'date_ret_theo',
        'distance',
        'montant_jour',
        'duree_sejour',
        'cout_km',
        'etat_vehi',
        'date_modif',
        'user_modif',
        'date_signature_ag',
        'description',
        'date_cloture',
        'user_cloture',
        'montant_mois',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_chan' => 'decimal:4',
            'date_depart_siege' => 'datetime',
            'date_arrivee_site' => 'datetime',
            'date_depart_site' => 'datetime',
            'date_retour_siege' => 'datetime',
            'temps_mis' => 'decimal:4',
            'date_ret_theo' => 'datetime',
            'distance' => 'decimal:4',
            'montant_jour' => 'decimal:4',
            'duree_sejour' => 'decimal:4',
            'cout_km' => 'decimal:4',
            'date_modif' => 'datetime',
            'date_signature_ag' => 'datetime',
            'date_cloture' => 'datetime',
            'montant_mois' => 'decimal:4',
        ];
    }
}
