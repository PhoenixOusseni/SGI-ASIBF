<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.GIPD_TYPE_INTERVENTIONS.
 */
class GipdTypeInterventions extends Model
{
    protected $table = 'gipd_type_interventions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_type_inter',
        'libelle_type',
        'description_type',
    ];

}
