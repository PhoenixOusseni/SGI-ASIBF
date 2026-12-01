<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.FACTUREFSSEUR.
 */
class Facturefsseur extends Model
{
    protected $table = 'facturefsseur';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'num_fact',
        'num_decl',
        'date_fact',
        'fsseur',
        'montant_fact',
        'numcom_conf',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_fact' => 'datetime',
            'montant_fact' => 'decimal:3',
        ];
    }
}
