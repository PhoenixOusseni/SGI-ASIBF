<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.MOIS.
 */
class Mois extends Model
{
    protected $table = 'mois';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code_mois',
        'libelle_mois',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'code_mois' => 'integer',
        ];
    }
}
