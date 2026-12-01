<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.EQUIPES.
 */
class Equipes extends Model
{
    protected $table = 'equipes';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numeq',
        'nom_eq',
        'matri_chefeq',
        'nom_chefeq',
        'prenom_chefeq',
        'matri_adjeq',
        'nom_adjeq',
        'prenom_adjeq',
        'section_eq',
        'desactive',
        'observations',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numeq' => 'integer',
        ];
    }
}
