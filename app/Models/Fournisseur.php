<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FOURNISSEUR.
 */
class Fournisseur extends Model
{
    protected $table = 'fournisseur';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numfournisseur',
        'nomfournisseur',
        'adressefournisseur',
        'paysfurnisseur',
        'villefournisseur',
        'telephonefixe',
        'telephonefax',
        'email',
        'siteweb',
        'matri_sgi',
    ];

}
