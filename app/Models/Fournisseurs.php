<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FOURNISSEURS.
 */
class Fournisseurs extends Model
{
    protected $table = 'fournisseurs';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_fsseur',
        'nompren_fsseur',
        'adressefournisseur',
        'paysfournisseur',
        'villefournisseur',
        'telephonefixe',
        'email',
        'etat_fsseur',
        'userinsert',
    ];

}
