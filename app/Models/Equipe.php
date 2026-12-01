<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.EQUIPE.
 */
class Equipe extends Model
{
    protected $table = 'equipe';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numero_equip',
        'nom_equip',
        'chef_matri_emp',
        'chefadj_matri_emp',
        'actif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numero_equip' => 'integer',
        ];
    }
}
