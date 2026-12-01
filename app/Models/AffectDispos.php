<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AFFECT_DISPOS.
 */
class AffectDispos extends Model
{
    protected $table = 'affect_dispos';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_dispo',
        'matri_emp',
        'date_debut',
        'date_fin',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
        ];
    }
}
