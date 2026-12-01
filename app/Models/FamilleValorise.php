<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FAMILLE_VALORISE.
 */
class FamilleValorise extends Model
{
    protected $table = 'famille_valorise';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'f_famille',
        'f_valeur',
        'f_date',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'f_valeur' => 'decimal:3',
            'f_date' => 'datetime',
        ];
    }
}
