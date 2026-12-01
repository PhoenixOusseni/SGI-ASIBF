<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.VEHICULES.
 */
class Vehicules extends Model
{
    protected $table = 'vehicules';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_vehi',
        'ref_grp',
        'imma_vehi',
        'marq_vehi',
        'coul_vehi',
        'carb_vehi',
        'puiss_vehi',
        'ech_vehi',
        'classe_vehi',
        'grp_vehi',
        'nivconso',
        'typeconso',
        'dispo_vehi',
        'puissance_vehi',
        'proc_vis',
        'periodicite',
        'der_vis',
        'etat_vis',
        'situa_vehi',
        'tpe_vehi',
        'date_acqui',
        'dateden_assur',
        'dateproc_assur',
        'present_parc',
        'num_cptevehi',
        'code_genr',
        'date_immatriculation',
        'modele',
        'numserie',
        'designation_veh',
        'chemin_carte',
        'prix_loc_jour',
        'prix_loc_mois',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nivconso' => 'decimal:3',
            'puissance_vehi' => 'decimal:4',
            'proc_vis' => 'datetime',
            'periodicite' => 'decimal:4',
            'der_vis' => 'datetime',
            'date_acqui' => 'datetime',
            'dateden_assur' => 'datetime',
            'dateproc_assur' => 'datetime',
            'code_genr' => 'integer',
            'date_immatriculation' => 'datetime',
            'prix_loc_jour' => 'decimal:3',
            'prix_loc_mois' => 'decimal:3',
        ];
    }
}
