<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Table Oracle ASIBF.M_ORDREMISSIONS.
 */
class MOrdremissions extends Model
{
    protected $table = 'm_ordremissions';

    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'numero_od',
        'matriaum_od',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'numero_od' => 'integer',
        ];
    }
}
