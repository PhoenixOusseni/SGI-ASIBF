<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SOCIETE.
 */
class Societe extends Model
{
    protected $table = 'societe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_soc',
        'libelle_soc',
    ];

}
