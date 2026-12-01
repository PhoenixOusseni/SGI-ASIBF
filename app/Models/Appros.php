<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.APPROS.
 */
class Appros extends Model
{
    protected $table = 'appros';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_appro',
        'date_appro',
        'qute_appro',
        'indprec',
        'indsuiv',
        'nom_sta',
        'imma_vehi',
        'lib_car',
        'prix_carb',
        'conso100',
        'maj',
        'numfact',
        'affect_vehi',
        'tpe_vehi',
        'matri_emp',
        'regularisation',
        'user_dot',
        'destination_vehi',
        'valgipd',
        'codegipd',
        'date_insert',
        'num_vehi',
        'num_chan',
        'num_site',
        'type_destination',
        'etat_appros',
        'matri_emp_affect',
        'user_update',
        'date_update',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_appro' => 'datetime',
            'qute_appro' => 'decimal:3',
            'indprec' => 'decimal:0',
            'indsuiv' => 'decimal:0',
            'prix_carb' => 'decimal:3',
            'conso100' => 'decimal:3',
            'date_insert' => 'datetime',
            'date_update' => 'datetime',
        ];
    }
}
