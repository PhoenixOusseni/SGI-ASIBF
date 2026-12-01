<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.CP_MENSUEL.
 */
class CpMensuel extends Model
{
    protected $table = 'cp_mensuel';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'annee',
        'mois',
        'montant',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'montant' => 'integer',
        ];
    }
}
