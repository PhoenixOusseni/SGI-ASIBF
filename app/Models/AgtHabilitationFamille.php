<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AGT_HABILITATION_FAMILLE.
 */
class AgtHabilitationFamille extends Model
{
    protected $table = 'agt_habilitation_famille';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'codeuser',
        'codefamille',
        'couleur',
    ];

}
