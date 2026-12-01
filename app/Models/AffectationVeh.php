<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AFFECTATION_VEH.
 */
class AffectationVeh extends Model
{
    protected $table = 'affectation_veh';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'matri_emp',
        'num_vehi',
        'date_affect_vehid',
        'date_affect_vehif',
        'dateinsert',
        'userinsert',
        'usermodif',
        'date_modif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_affect_vehid' => 'datetime',
            'date_affect_vehif' => 'datetime',
            'dateinsert' => 'datetime',
            'date_modif' => 'datetime',
        ];
    }
}
