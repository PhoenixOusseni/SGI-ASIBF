<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.ENTREES.
 */
class Entrees extends Model
{
    protected $table = 'entrees';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_ent',
        'matri_fsseur',
        'date_ent',
        'lib_ent',
        'ref_ent',
        'numbl_ent',
        'date_ent_insert',
        'date_ent_update',
        'user_ent_insert',
        'user_ent_update',
        'type_ent',
        'magasin',
        'maj_ent',
        'vehicule',
        'valextract',
        'codefamille',
        'datevalidation',
        'f_famille',
        'regula',
        'bcnib',
        'bfsseur',
        'nomprenperso_ent',
        'identitefsseur',
        'genre_ent',
        'code_dest',
        'user_ent_validation',
        'vregul',
        'dateregul',
        'accordregul',
        'etat_entree',
        'ach_matri_emp',
        'dot_matri_emp',
        'num_chan',
        'valeur_totale',
        'etat_conf_ent_mag',
        'date_conf_ent_mag',
        'user_conf_ent_mag',
        'etat_conf_ent_cpt',
        'date_conf_ent_cpt',
        'user_conf_ent_cpt',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'num_ent' => 'integer',
            'date_ent' => 'datetime',
            'date_ent_insert' => 'datetime',
            'date_ent_update' => 'datetime',
            'codefamille' => 'decimal:4',
            'datevalidation' => 'datetime',
            'dateregul' => 'datetime',
            'num_chan' => 'integer',
            'valeur_totale' => 'integer',
            'date_conf_ent_mag' => 'datetime',
            'date_conf_ent_cpt' => 'datetime',
        ];
    }
}
