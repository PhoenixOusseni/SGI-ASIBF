<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.AFFECTATION.
 */
class Affectation extends Model
{
    protected $table = 'affectation';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numeq',
        'numsite',
        'num_per',
        'date_daffect',
        'travaux_aff',
        'duree',
        'observations',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numeq' => 'integer',
            'date_daffect' => 'datetime',
            'duree' => 'decimal:0',
        ];
    }
}
