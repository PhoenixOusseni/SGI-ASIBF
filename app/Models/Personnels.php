<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.PERSONNELS.
 */
class Personnels extends Model
{
    protected $table = 'personnels';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_emp',
        'nom_emp',
        'prenom_emp',
        'profession',
        'dispo_emp',
        'num_cpteemp',
        'sup_matri_emp',
        'telephone',
        'desactiver',
        'categorie',
        'date_change_cat',
        'user_change_cat',
        'statut',
    ];

}
