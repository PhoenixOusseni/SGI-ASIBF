<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.SALAIRE_MENSUEL.
 */
class SalaireMensuel extends Model
{
    protected $table = 'salaire_mensuel';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'annee',
        'mois',
        'cout_mensuel',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'cout_mensuel' => 'integer',
        ];
    }
}
