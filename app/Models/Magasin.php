<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MAGASIN.
 */
class Magasin extends Model
{
    protected $table = 'magasin';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_mag',
        'libelle_mag',
        'emplacement_mag',
        'nom_pren_resp_mag',
        'contact_resp_mag',
    ];

}
