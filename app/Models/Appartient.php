<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.APPARTIENT.
 */
class Appartient extends Model
{
    protected $table = 'appartient';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numeq',
        'num_jour',
        'date_dentre',
        'date_dsortie',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numeq' => 'integer',
            'date_dentre' => 'datetime',
        ];
    }
}
